<?php

namespace App\Http\Controllers\API\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Notification;

class AdminNotificationController extends Controller
{
    public function index()
    {
        try {
            $notifications = Notification::latest()->get();
            $unreadCount = Notification::where('is_read', 0)->count();

            return response()->json([
                'success' => true,
                'message' => 'Berhasil mengambil notifikasi',
                'unread_count' => $unreadCount,
                'data' => $notifications
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil notifikasi: ' . $e->getMessage()
            ], 500);
        }
    }

    public function markAllAsRead()
    {
        try {
            Notification::where('is_read', 0)->update(['is_read' => 1]);

            return response()->json([
                'success' => true,
                'message' => 'Semua notifikasi telah ditandai dibaca'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui status: ' . $e->getMessage()
            ], 500);
        }
    }
}