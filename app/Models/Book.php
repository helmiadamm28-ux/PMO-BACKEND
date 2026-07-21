<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'author',
        'publisher',
        'year_published',
        'isbn',
        'category_id',
        'bookshelf_id',
        'stock',
        'cover_image',
        'pages',
        'description',
    ];


    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
    
    public function borrowings()
    {
        return $this->belongsToMany(Borrowing::class, 'book_borrowing', 'book_id', 'borrowing_id');
    }

    public function bookshelf(): BelongsTo
    {
        return $this->belongsTo(Bookshelf::class);
    }
}