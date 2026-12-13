<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'school_id',
        'isbn',
        'code',
        'title',
        'author',
        'category',
        'total_copies',
        'borrowed_count',
    ];

    public function school()
    {
        return $this->belongsTo(Schools::class, 'school_id');
    }

    public function borrowedBooks()
    {
        return $this->hasMany(BorrowedBook::class, 'book_id');
    }
}