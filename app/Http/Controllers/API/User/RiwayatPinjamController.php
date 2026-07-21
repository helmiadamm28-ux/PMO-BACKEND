<?php

namespace App\Http\Controllers\API\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Borrowing;
use Carbon\Carbon;

class RiwayatPinjamController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $borrowings = Borrowing::with(['details.book'])
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();

        $sedangDipinjam = [];
        $pengembalian = [];

        foreach ($borrowings as $borrow) {
            $isLate = false;
            $sisaHari = 0;

            if (($borrow->status === 'approved' || $borrow->status === 'overdue') && empty($borrow->actual_return_date)) {
                $returnDate = Carbon::parse($borrow->return_date);
                $now = Carbon::now();

                if ($now->greaterThan($returnDate)) {
                    $isLate = true;
                    $sisaHari = $now->diffInDays($returnDate);
                } else {
                    $sisaHari = $now->diffInDays($returnDate);
                }
            }

            if ($borrow->status === 'overdue') {
                $isLate = true;
            }

            $formattedDetails = [];
            foreach ($borrow->details as $detail) {
                if ($detail->book) {
                    $formattedDetails[] = [
                        'book_id' => $detail->book->id,
                        'title' => $detail->book->title,
                        'author' => $detail->book->author,
                        'year' => $detail->book->year ?? $detail->book->tahun_terbit,
                        'cover_image' => $detail->book->cover_image,
                        'qty' => $detail->qty,
                    ];
                }
            }

            $item = [
                'id' => $borrow->id,
                'kode_peminjaman' => $borrow->kode_peminjaman,
                'borrow_date' => $borrow->borrow_date,
                'return_date' => $borrow->return_date,
                'actual_return_date' => $borrow->actual_return_date,
                'status' => $borrow->status,
                'is_late' => $isLate,
                'sisa_hari' => $sisaHari,
                'books' => $formattedDetails,
            ];

            if ($isLate || $borrow->status === 'overdue' || $borrow->status === 'returned' || !empty($borrow->actual_return_date) || $borrow->status === 'rejected') {
                $pengembalian[] = $item;
            } else if ($borrow->status === 'approved' && empty($borrow->actual_return_date)) {
                $sedangDipinjam[] = $item;
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Berhasil mengambil riwayat peminjaman',
            'data' => [
                'sedang_dipinjam' => $sedangDipinjam,
                'pengembalian' => $pengembalian
            ]
        ], 200);
    }

    public function store(Request $request)
    {
        //
    }

    public function show(string $id)
    {
        //
    }

    public function update(Request $request, string $id)
    {
        //
    }

    public function destroy(string $id)
    {
        //
    }
}