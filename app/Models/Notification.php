<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'borrowing_id',
        'title',
        'message',
        'status',
    ];

    public function borrowing()
    {
        return $this->belongsTo(Borrowing::class);
    }
}