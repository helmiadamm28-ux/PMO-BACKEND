<?php

namespace App\Http\Controllers\API\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Borrowing;
use App\Models\Notification;
use App\Models\Book;
use App\Models\User;
use Firebase\JWT\JWT;

class AdminBorrowingController extends Controller
{
    public function index(Request $request)
    {
        try {
            $status = $request->query('status', 'pending');

            $borrowings = Borrowing::with(['user', 'details.book'])
                ->where('status', $status)
                ->latest()
                ->get();

            return response()->json([
                'success' => true,
                'message' => 'Berhasil mengambil daftar peminjaman',
                'data' => $borrowings
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data peminjaman: ' . $e->getMessage()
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

            return response()->json([
                'success' => true,
                'message' => 'Berhasil mengambil detail peminjaman',
                'data' => $borrowing
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil detail peminjaman: ' . $e->getMessage()
            ], 500);
        }
    }

    public function verifikasiPeminjaman(Request $request, $id)
    {
        return \DB::transaction(function () use ($id) {
            $borrowing = Borrowing::with(['details', 'user'])->findOrFail($id);
            
            if ($borrowing->status === 'approved') {
                return response()->json([
                    'success' => false,
                    'message' => 'Peminjaman ini sudah diverifikasi sebelumnya.'
                ], 400);
            }

            $tahun = date('Y');
            $nomorUrut = str_pad(Borrowing::whereYear('created_at', $tahun)->whereNotNull('kode_peminjaman')->count() + 1, 4, '0', STR_PAD_LEFT);
            $kodePeminjaman = "PMJ-{$tahun}-{$nomorUrut}";

            $borrowing->update([
                'status' => 'approved',
                'kode_peminjaman' => $kodePeminjaman 
            ]);

            foreach ($borrowing->details as $detail) {
                $book = Book::find($detail->book_id);
                if ($book) {
                    $book->decrement('stock', $detail->qty);
                }
            }

            Notification::create([
                'user_id' => $borrowing->user_id,
                'borrowing_id' => $borrowing->id,
                'title' => 'Peminjaman Disetujui',
                'message' => "Pengajuan buku kamu disetujui dengan kode {$kodePeminjaman}. Silakan ambil buku di perpustakaan.",
                'status' => 'approved',
            ]);

            $user = $borrowing->user;
            if ($user && $user->fcm_token) {
                $this->sendPushNotification(
                    $user->fcm_token,
                    'Peminjaman Disetujui',
                    "Pengajuan buku kamu disetujui dengan kode {$kodePeminjaman}."
                );
            }

            return response()->json([
                'success' => true,
                'message' => 'Peminjaman berhasil diverifikasi dan stok buku telah diperbarui!',
                'data' => $borrowing->load('details.book')
            ], 200);
        });
    }

    public function tolakPeminjaman(Request $request, $id)
    {
        try {
            $borrowing = Borrowing::findOrFail($id);

            if ($borrowing->status !== 'pending') {
                return response()->json([
                    'success' => false,
                    'message' => 'Hanya peminjaman berstatus pending yang dapat ditolak.'
                ], 400);
            }

            $borrowing->update([
                'status' => 'rejected'
            ]);

            Notification::create([
                'user_id' => $borrowing->user_id,
                'borrowing_id' => $borrowing->id,
                'title' => 'Peminjaman Ditolak',
                'message' => 'Mohon maaf, pengajuan peminjaman buku kamu ditolak oleh admin.',
                'status' => 'rejected',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Peminjaman berhasil ditolak!',
                'data' => $borrowing
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menolak peminjaman: ' . $e->getMessage()
            ], 500);
        }
    }

    private function sendPushNotification($deviceToken, $title, $body)
    {
        $credentialsPath = storage_path('app/json/firebase_credentials.json');
        if (!file_exists($credentialsPath)) {
            \Log::error("=== [FCM BACKEND LOG] File firebase_credentials.json TIDAK DITEMUKAN! ===");
            return false;
        }

        $credentials = json_decode(file_get_contents($credentialsPath), true);
        $projectId = $credentials['project_id'];

        $accessToken = $this->getGoogleAccessToken($credentials);
        if (empty($accessToken)) {
            \Log::error("=== [FCM BACKEND LOG] Gagal mendapatkan Google Access Token via JWT ===");
            return false;
        }

        $url = "https://fcm.googleapis.com/v1/projects/{$projectId}/messages:send";

        $data = [
            "message" => [
                "token" => $deviceToken,
                "notification" => [
                    "title" => $title,
                    "body" => $body
                ],
                "android" => [
                    "notification" => [
                        "sound" => "default",
                        "channel_id" => "pustakita_high_channel"
                    ]
                ],
                "data" => [
                    "click_action" => "FLUTTER_NOTIFICATION_CLICK",
                    "type" => "borrowing_approved"
                ]
            ]
        ];

        $headers = [
            'Authorization: Bearer ' . $accessToken,
            'Content-Type: application/json',
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        
        $result = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        \Log::info("=== [FCM BACKEND LOG] HTTP Status Code: " . $httpCode);
        \Log::info("=== [FCM BACKEND LOG] Response Result: " . $result);
        
        return $result;
    }

    private function getGoogleAccessToken($credentials)
    {
        $now = time();
        $payload = [
            'iss' => $credentials['client_email'],
            'scope' => 'https://www.googleapis.com/auth/firebase.messaging',
            'aud' => 'https://oauth2.googleapis.com/token',
            'exp' => $now + 3600,
            'iat' => $now
        ];

        $jwt = JWT::encode($payload, $credentials['private_key'], 'RS256');

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, 'https://oauth2.googleapis.com/token');
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
            'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
            'assertion' => $jwt
        ]));

        $response = json_decode(curl_exec($ch), true);
        curl_close($ch);

        return $response['access_token'] ?? '';
    }
}