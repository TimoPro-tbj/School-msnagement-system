<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentIdCard extends Model
{
    use HasFactory;

    protected $fillable = [
        'school_id',
        'student_id',
        'course_id',
        'card_number',
        'class_name',
        'status',
        'issued_at',
        'expires_at',
    ];

    protected $casts = [
        'issued_at' => 'date',
        'expires_at' => 'date',
    ];

    public function school()
    {
        return $this->belongsTo(Schools::class, 'school_id');
    }

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    public function course()
    {
        return $this->belongsTo(Courses::class, 'course_id');
    }

    public function borrowedBooks()
    {
        return $this->hasMany(BorrowedBook::class, 'student_id_card_id');
    }
}