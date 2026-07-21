<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class AdminExtensionController extends Controller
{
    public function index(Request $request)
    {
        try {
            $status = $request->query('status', 'pending');

            $extensions = DB::table('borrowings')
                ->join('users', 'borrowings.user_id', '=', 'users.id')
                ->select(
                    'borrowings.id',
                    'users.name as user_name',
                    'borrowings.kode_peminjaman',
                    'borrowings.borrow_date',
                    'borrowings.status'
                )
                ->where('borrowings.status', $status)
                ->latest('borrowings.created_at')
                ->get();

            return response()->json([
                'success' => true,
                'message' => 'Berhasil mengambil daftar pengajuan perpanjangan',
                'data' => $extensions
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data pengajuan: ' . $e->getMessage()
            ], 500);
        }
    }

    public function show($id)
    {
        try {
            $extension = DB::table('borrowings')
                ->join('users', 'borrowings.user_id', '=', 'users.id')
                ->select(
                    'borrowings.id',
                    'users.name as user_name',
                    'users.email as user_email',
                    'borrowings.kode_peminjaman',
                    'borrowings.borrow_date as tanggal_pinjam',
                    'borrowings.return_date as jatuh_tempo',
                    'borrowings.status'
                )
                ->where('borrowings.id', $id)
                ->first();

            if (!$extension) {
                return response()->json([
                    'success' => false,
                    'message' => 'Detail pengajuan tidak ditemukan'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'message' => 'Berhasil mengambil detail pengajuan',
                'data' => [
                    'info_anggota' => [
                        'name' => $extension->user_name,
                        'email' => $extension->user_email,
                    ],
                    'detail_peminjaman' => [
                        'kode_peminjaman' => $extension->kode_peminjaman,
                        'tanggal_pinjam' => $extension->tanggal_pinjam,
                        'jatuh_tempo' => $extension->jatuh_tempo,
                    ],
                    'status' => $extension->status
                ]
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil detail pengajuan: ' . $e->getMessage()
            ], 500);
        }
    }

    public function verify(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'status' => 'required|in:approved,rejected'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $borrowing = DB::table('borrowings')->where('id', $id)->first();

            if (!$borrowing) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data peminjaman tidak ditemukan'
                ], 404);
            }

            $updateData = [
                'status' => $request->status,
                'updated_at' => now()
            ];

            if ($request->status === 'approved') {
                $currentCode = $borrowing->kode_peminjaman; 
                $parts = explode('-', $currentCode);
                
                if (count($parts) === 3) {
                    $prefix = $parts[0]; 
                    $year = $parts[1];   
                    $number = (int)$parts[2]; 
                    
                    $nextNumber = $number + 1;
                    $newCode = $prefix . '-' . $year . '-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
                } else {
                    $newCode = $currentCode;
                }

                $updateData['kode_peminjaman'] = $newCode;
                $updateData['return_date'] = date('Y-m-d', strtotime($borrowing->return_date . ' + 7 days'));
            }

            DB::table('borrowings')->where('id', $id)->update($updateData);

            return response()->json([
                'success' => true,
                'message' => 'Status pengajuan perpanjangan berhasil diperbarui',
                'status_baru' => $request->status,
                'kode_baru' => $updateData['kode_peminjaman'] ?? $borrowing->kode_peminjaman
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memproses verifikasi: ' . $e->getMessage()
            ], 500);
        }
    }
}