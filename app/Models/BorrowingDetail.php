<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BorrowingDetail extends Model
{
    use HasFactory;

    protected $table = 'borrowing_details';

    protected $fillable = [
        'borrowing_id',
        'book_id',
        'qty',
    ];

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public function borrowing()
    {
        return $this->belongsTo(Borrowing::class);
    }
}