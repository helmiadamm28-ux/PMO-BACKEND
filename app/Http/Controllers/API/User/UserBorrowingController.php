<?php

namespace App\Http\Controllers\API\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Borrowing;
use App\Models\BorrowingDetail;
use App\Models\Book;
use App\Models\Notification;

class UserBorrowingController extends Controller
{
    public function pinjamBuku(Request $request)
    {
        $request->validate([
            'borrow_date' => 'required|date_format:Y-m-d',
            'return_date' => 'required|date_format:Y-m-d|after_or_equal:borrow_date',
            'book_ids'    => 'required|array',
        ]);

        return \DB::transaction(function () use ($request) {
            $borrowing = Borrowing::create([
                'user_id'     => auth()->id(),
                'borrow_date' => $request->borrow_date,
                'return_date' => $request->return_date,
                'status'      => 'pending', 
            ]);

            foreach ($request->book_ids as $bookId) {
                BorrowingDetail::create([
                    'borrowing_id' => $borrowing->id,
                    'book_id'      => $bookId,
                    'qty'          => 1,
                ]);
            }

            Notification::create([
                'user_id' => auth()->id(),
                'borrowing_id' => $borrowing->id,
                'title' => 'Pengajuan Peminjaman',
                'message' => 'Permintaan peminjaman buku kamu telah dikirim ke admin.',
                'status' => 'pending',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Pengajuan peminjaman berhasil dikirim. Menunggu konfirmasi admin!',
                'data'    => $borrowing->load('details.book')
            ], 201);
        });
    }
}