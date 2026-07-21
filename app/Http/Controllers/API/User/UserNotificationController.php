<?php

namespace App\Http\Controllers\API\User;

use App\Http\Controllers\Controller;
use App\Models\Notification;

class UserNotificationController extends Controller
{
    public function daftarNotifikasi()
    {
        $notifications = Notification::where('user_id', auth()->id())
            ->with(['borrowing.details.book'])
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar notifikasi berhasil diambil.',
            'data' => $notifications
        ], 200);
    }
}