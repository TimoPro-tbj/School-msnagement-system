<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BorrowedBook extends Model
{
    use HasFactory;

    protected $fillable = [
        'school_id',
        'student_id',
        'student_id_card_id',
        'book_id',
        'librarian_id',
        'student_id_card_number',
        'class_or_course_name',
        'borrowed_at',
        'due_date',
        'returned_at',
        'status',
    ];

    protected $casts = [
        'borrowed_at' => 'datetime',
        'due_date' => 'date',
        'returned_at' => 'datetime',
    ];

    public function school()
    {
        return $this->belongsTo(Schools::class, 'school_id');
    }

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    public function idCard()
    {
        return $this->belongsTo(StudentIdCard::class, 'student_id_card_id');
    }

    public function book()
    {
        return $this->belongsTo(Book::class, 'book_id');
    }

    public function librarian()
    {
        return $this->belongsTo(Librarian::class, 'librarian_id');
    }
}