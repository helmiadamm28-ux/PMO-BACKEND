<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AdminMemberController extends Controller
{
    public function index(Request $request)
    {
        try {
            $search = $request->query('search');

            $query = \DB::table('users')->where('role', 'user');

            if ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', '%' . $search . '%')
                      ->orWhere('email', 'like', '%' . $search . '%');
                });
            }

            $members = $query->latest('created_at')->get();

            return response()->json([
                'success' => true,
                'message' => 'Berhasil mengambil daftar anggota',
                'data'    => $members
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data anggota: ' . $e->getMessage()
            ], 500);
        }
    }

    public function show($id)
    {
        try {
            $member = \DB::table('users')->where('role', 'user')->where('id', $id)->first();

            if (!$member) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anggota tidak ditemukan'
                ], 404);
            }

            $totalPinjaman = \DB::table('borrowings')->where('user_id', $id)->count();

            $sedangDipinjam = \DB::table('borrowings')
                ->where('user_id', $id)
                ->whereIn('status', ['approved', 'borrowed', 'overdue'])
                ->count();

            $riwayat = \DB::table('borrowings')
                ->where('user_id', $id)
                ->latest()
                ->get();

            $tarifDendaPerHari = 5000;
            $totalDendaAktif = 0;
            $today = Carbon::now();

            foreach ($riwayat as $b) {
                if (in_array($b->status, ['approved', 'borrowed', 'overdue']) && $b->return_date) {
                    $returnDate = Carbon::parse($b->return_date);
                    if ($today->gt($returnDate)) {
                        $lateDays = $today->diffInDays($returnDate);
                        $totalDendaAktif += ($lateDays * $tarifDendaPerHari);
                    }
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Berhasil mengambil detail anggota secara real-time',
                'data' => [
                    'info' => [
                        'id' => $member->id,
                        'name' => $member->name,
                        'email' => $member->email,
                    ],
                    'summary' => [
                        'total_pinjaman' => $totalPinjaman,
                        'sedang_dipinjam' => $sedangDipinjam,
                        'denda_aktif' => $totalDendaAktif,
                    ],
                    'riwayat' => $riwayat
                ]
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data anggota: ' . $e->getMessage()
            ], 500);
        }
    }
}