<?php

namespace App\Http\Controllers\API\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;

class UserCategoriesController extends Controller
{
    public function daftarKategori()
    {
        $categories = Category::with('books')->get();
        return response()->json([
            'message' => 'Daftar Kategori Buku',
            'data' => $categories
        ], 200);
    }

}
