<?php

namespace App\Http\Controllers\API\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Book;

class UserBookController extends Controller
{
   public function koleksiBuku(Request $request)
    {
        $categoryId = $request->query('category_id');
        $query = Book::with('category', 'bookshelf');
        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        $books = $query->get();
        return response()->json([
            'success' => true,
            'message' => $categoryId ? 'List of books filtered by category' : 'List of all books',
            'data' => $books
        ], 200);
    }

   public function getNewlyAddedBooks()
    {
        try {
            $books = Book::with(['category', 'bookshelf'])
                ->latest()
                ->take(10)
                ->get();

            return response()->json([
                'success' => true,
                'message' => 'Berhasil mengambil data buku terbaru',
                'data' => $books
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data buku: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getPopularBooks()
    {
        try {
            $popularIds = \DB::table('borrowings')
                ->select('id', \DB::raw('COUNT(kode_peminjaman) as borrowings_count'))
                ->groupBy('id')
                ->orderBy('borrowings_count', 'desc')
                ->take(10)
                ->pluck('id');

            if ($popularIds->isEmpty()) {
                $books = Book::with(['category', 'bookshelf'])->take(10)->get();
            } else {
                $books = Book::with(['category', 'bookshelf'])
                    ->whereIn('id', $popularIds)
                    ->orderByRaw(\DB::raw("FIELD(id, " . implode(',', $popularIds->toArray()) . ")"))
                    ->get();
            }

            return response()->json([
                'success' => true,
                'message' => 'Berhasil mengambil data buku terpopuler',
                'data' => $books
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data buku: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getRecommendedBooks()
{
    try {
        $books = Book::with(['category', 'bookshelf'])
            ->inRandomOrder()
            ->take(6)
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Berhasil mengambil data rekomendasi buku',
            'data' => $books
        ], 200);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Gagal mengambil data buku: ' . $e->getMessage()
        ], 500);
    }
}
}
