<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExamResult extends Model
{
    use HasFactory;

protected $fillable = [
    'school_id',
    'student_id',
    'course_id',
    'academic_term_id', // Add this
    'exam_name',
    'term',
    'score',
    'max_score',
    'grade_letter',
];

public function academicTerm()
{
    return $this->belongsTo(AcademicTerm::class, 'academic_term_id');
}
    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    public function course()
    {
        return $this->belongsTo(Courses::class, 'course_id');
    }

    public function school()
    {
        return $this->belongsTo(Schools::class, 'school_id');
    }
}