<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CourseRoom extends Model
{
    use HasFactory;

    protected $fillable = [
        'school_id',
        'course_id',
        'room_name',
        'stream_code',
        'class_teacher_id',
    ];

    public function school(): BelongsTo
    {
        return $this->belongsTo(Schools::class, 'school_id');
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Courses::class, 'course_id');
    }

    public function classTeacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class, 'class_teacher_id');
    }

    public function students(): HasMany
    {
        return $this->hasMany(Student::class, 'course_room_id');
    }

    public function timetables(): HasMany
    {
        return $this->hasMany(Timetable::class, 'course_room_id');
    }
}