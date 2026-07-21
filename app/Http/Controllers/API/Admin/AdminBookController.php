<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AdminBookController extends Controller
{
    public function index()
    {
        try {
            $books = Book::with(['category', 'bookshelf'])
                ->latest()
                ->get();

            return response()->json([
                'success' => true,
                'message' => 'Berhasil mengambil semua data buku',
                'data' => $books
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data buku: ' . $e->getMessage()
            ], 500);
        }
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'publisher' => 'required|string|max:255',
            'year_published' => 'required|integer',
            'isbn' => 'required|string|unique:books,isbn',
            'category_id' => 'required|exists:categories,id',
            'stock' => 'required|integer|min:0',
            'bookshelf_id' => 'required|exists:bookshelves,id',
            'cover_image' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $book = Book::create([
                'title' => $request->title,
                'author' => $request->author,
                'publisher' => $request->publisher,
                'year_published' => $request->year_published,
                'isbn' => $request->isbn,
                'category_id' => $request->category_id,
                'stock' => $request->stock,
                'bookshelf_id' => $request->bookshelf_id,
                'cover_image' => $request->cover_image
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Buku berhasil ditambahkan',
                'data' => $book
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan buku: ' . $e->getMessage()
            ], 500);
        }
    }
}