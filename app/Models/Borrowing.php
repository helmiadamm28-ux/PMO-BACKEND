<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Borrowing extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'kode_peminjaman',
        'borrow_date',
        'return_date',
        'actual_return_date',
        'status',
        'notes',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    

    public function details()
    {
        return $this->hasMany(BorrowingDetail::class);
    }

    public function books()
    {
        return $this->belongsToMany(Book::class, 'book_borrowing', 'borrowing_id', 'book_id');
    }
}