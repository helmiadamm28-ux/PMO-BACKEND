<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $kategoriSejarah = DB::table('categories')->insertGetId([
            'name' => 'Sejarah',
            'image' => 'https://example.com/images/sejarah.png', 
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $kategoriSains = DB::table('categories')->insertGetId([
            'name' => 'Sains & Teknologi',
            'image' => 'https://example.com/images/sains.png',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $kategoriNovel = DB::table('categories')->insertGetId([
            'name' => 'Novel & Sastra',
            'image' => 'https://example.com/images/novel.png',
            'created_at' => now(),
            'updated_at' => now(),
        ]);


        $rakA1 = DB::table('bookshelves')->insertGetId([
            'name' => 'Rak A1',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $rakB2 = DB::table('bookshelves')->insertGetId([
            'name' => 'Rak B2',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $rakC3 = DB::table('bookshelves')->insertGetId([
            'name' => 'Rak C3',
            'created_at' => now(),
            'updated_at' => now(),
        ]);


        DB::table('books')->insert([
            [
                'title' => 'Bukan 350 Tahun Dijajah',
                'author' => 'G.J. Resink',
                'publisher' => 'Komunitas Bambu',
                'year_published' => 2012,
                'isbn' => '9789793731452',
                'category_id' => $kategoriSejarah,
                'bookshelf_id' => $rakA1,         
                'stock' => 10,
                'cover_image' => 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?w=400',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Madilog',
                'author' => 'Tan Malaka',
                'publisher' => 'Narasi',
                'year_published' => 2014,
                'isbn' => '9789791683821',
                'category_id' => $kategoriSejarah,
                'bookshelf_id' => $rakA1,         
                'stock' => 5,
                'cover_image' => 'https://images.unsplash.com/photo-1512820790803-83ca734da794?w=400',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Pengantar Sains Data dengan Python',
                'author' => 'Dr. Budi Santoso',
                'publisher' => 'TechPress Indonesia',
                'year_published' => 2023,
                'isbn' => '9786021234567',
                'category_id' => $kategoriSains,   
                'category_id' => $kategoriSains,   
                'bookshelf_id' => $rakB2,          
                'stock' => 8,
                'cover_image' => 'https://images.unsplash.com/photo-1532012197267-da84d127e765?w=400',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Bumi Manusia',
                'author' => 'Pramoedya Ananta Toer',
                'publisher' => 'Lentera Dipantara',
                'year_published' => 2005,
                'isbn' => '9789799731234',
                'category_id' => $kategoriNovel,  
                'bookshelf_id' => $rakC3,         
                'stock' => 12,
                'cover_image' => 'https://images.unsplash.com/photo-1614849963640-9cc74b2a826f?w=400',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}