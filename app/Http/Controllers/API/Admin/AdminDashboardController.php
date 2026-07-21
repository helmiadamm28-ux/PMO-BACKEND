<?php

namespace App\Http\Controllers\API\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\User;
use App\Models\Borrowing;

class AdminDashboardController extends Controller
{
    public function getSummary()
    {
        try {
            $totalBuku = Book::count();
            $totalAnggota = User::where('role', 'user')->count();
            
            $sedangDipinjam = Borrowing::whereIn('status', ['approved', 'borrowed'])->count();
            $terlambat = Borrowing::where('status', 'overdue')->count();

            $pengajuanPeminjaman = Borrowing::where('status', 'pending')->count();
            $pengajuanPerpanjangan = \DB::table('borrowings')
                ->where('status', 'extension_pending')
                ->count();
            $pengajuanPengembalian = Borrowing::whereIn('status', ['approved', 'borrowed', 'overdue'])->count();

            return response()->json([
                'success' => true,
                'message' => 'Berhasil mengambil ringkasan dashboard',
                'data' => [
                    'total_buku' => $totalBuku,
                    'total_anggota' => $totalAnggota,
                    'sedang_dipinjam' => $sedangDipinjam,
                    'terlambat' => $terlambat,
                    'pengajuan_peminjaman' => $pengajuanPeminjaman,
                    'pengajuan_perpanjangan' => $pengajuanPerpanjangan,
                    'pengajuan_pengembalian' => $pengajuanPengembalian,
                ]
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil ringkasan: ' . $e->getMessage()
            ], 500);
        }
    }

    public function logout(Request $request)
    {
        try {
            if ($request->user()) {
                $request->user()->currentAccessToken()?->delete();
            }

            return response()->json([
                'success' => true,
                'message' => 'Berhasil logout'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => true,
                'message' => 'Logout lokal berhasil'
            ], 200);
        }
    }
}