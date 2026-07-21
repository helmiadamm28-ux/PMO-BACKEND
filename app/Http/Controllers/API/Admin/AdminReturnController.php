<?php

namespace App\Http\Controllers\API\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Borrowing;
use App\Models\Book;
use App\Models\Notification;
use Carbon\Carbon;

class AdminReturnController extends Controller
{
    public function index()
    {
        try {
            $borrowings = Borrowing::with(['user', 'details.book'])
                ->whereIn('status', ['approved', 'borrowed', 'overdue'])
                ->latest()
                ->get();

            $data = $borrowings->map(function ($b) {
                $returnDate = $b->return_date ? Carbon::parse($b->return_date)->startOfDay() : Carbon::now()->startOfDay();
                $today = Carbon::now()->startOfDay();
                $lateDays = $today->gt($returnDate) ? $today->diffInDays($returnDate) : 0;
                $fineRate = 5000;

                $bookTitle = $b->details->first()?->book?->title ?? 'Buku Tidak Diketahui';

                return [
                    'id' => $b->id,
                    'kode_peminjaman' => $b->kode_peminjaman ?? '-',
                    'peminjam' => $b->user->name ?? '-',
                    'buku' => $bookTitle,
                    'tanggal_pinjam' => $b->borrow_date ?? '-',
                    'tanggal_kembali' => $b->return_date ?? '-',
                    'terlambat_hari' => $lateDays,
                    'tarif_denda' => $fineRate,
                    'total_denda' => $lateDays * $fineRate,
                    'status_denda' => $lateDays > 0 ? 'Belum Dibayar' : 'Tepat Waktu',
                    'status' => $b->status,
                ];
            });

            return response()->json([
                'success' => true,
                'message' => 'Berhasil mengambil daftar peminjaman aktif',
                'data' => $data
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data: ' . $e->getMessage()
            ], 500);
        }
    }

    public function show($id)
    {
        try {
            $borrowing = Borrowing::with(['user', 'details.book'])->find($id);

            if (!$borrowing) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data peminjaman tidak ditemukan'
                ], 404);
            }

            $returnDate = $borrowing->return_date ? Carbon::parse($borrowing->return_date)->startOfDay() : Carbon::now()->startOfDay();
            $today = Carbon::now()->startOfDay();
            $lateDays = $today->gt($returnDate) ? $today->diffInDays($returnDate) : 0;
            $fineRate = 5000;

            $bookTitle = $borrowing->details->first()?->book?->title ?? 'Buku Tidak Diketahui';

            return response()->json([
                'success' => true,
                'message' => 'Detail pengembalian berhasil diambil',
                'data' => [
                    'id' => $borrowing->id,
                    'kode_peminjaman' => $borrowing->kode_peminjaman ?? '-',
                    'peminjam' => $borrowing->user->name ?? '-',
                    'buku' => $bookTitle,
                    'tanggal_pinjam' => $borrowing->borrow_date ?? '-',
                    'tanggal_kembali' => $borrowing->return_date ?? '-',
                    'terlambat_hari' => $lateDays,
                    'tarif_denda' => $fineRate,
                    'total_denda' => $lateDays * $fineRate,
                    'status_denda' => $lateDays > 0 ? 'Belum Dibayar' : 'Tepat Waktu',
                    'status' => $borrowing->status,
                ]
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil detail: ' . $e->getMessage()
            ], 500);
        }
    }

    public function payFine(Request $request, $id)
    {
        try {
            $borrowing = Borrowing::findOrFail($id);
            
            $borrowing->update([
                'notes' => 'Denda keterlambatan telah dibayar cash.',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Pembayaran denda berhasil dicatat!'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mencatat pembayaran: ' . $e->getMessage()
            ], 500);
        }
    }

    public function processReturn(Request $request, $id)
    {
        return \DB::transaction(function () use ($request, $id) {
            $borrowing = Borrowing::with(['details'])->findOrFail($id);

            if ($borrowing->status === 'returned') {
                return response()->json([
                    'success' => false,
                    'message' => 'Buku ini sudah dikembalikan sebelumnya.'
                ], 400);
            }

            $kondisiBuku = $request->input('kondisi_buku', 'Buku Baik');
            $catatan = $request->input('notes', '');
            $fullNotes = "Kondisi: {$kondisiBuku}. " . ($catatan ? "Catatan: {$catatan}" : "");

            $borrowing->update([
                'status' => 'returned',
                'actual_return_date' => now(),
                'notes' => $fullNotes,
            ]);

            foreach ($borrowing->details as $detail) {
                $book = Book::find($detail->book_id);
                if ($book) {
                    $book->increment('stock', $detail->qty);
                }
            }

            Notification::create([
                'user_id' => $borrowing->user_id,
                'borrowing_id' => $borrowing->id,
                'title' => 'Pengembalian Diverifikasi',
                'message' => "Pengembalian buku dengan kode {$borrowing->kode_peminjaman} telah berhasil diverifikasi oleh admin.",
                'status' => 'returned',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Pengembalian buku berhasil diproses dan stok telah diperbarui!',
                'data' => $borrowing
            ], 200);
        });
    }
}