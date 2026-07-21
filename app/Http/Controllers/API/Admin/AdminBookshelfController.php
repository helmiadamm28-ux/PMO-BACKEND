<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bookshelf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AdminBookshelfController extends Controller
{
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $bookshelf = Bookshelf::create([
                'name' => $request->name,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Rak berhasil ditambahkan',
                'data' => $bookshelf
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan rak: ' . $e->getMessage()
            ], 500);
        }
    }
}