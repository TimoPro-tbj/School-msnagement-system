<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Timetable extends Model
{
    protected $fillable = [
        'school_id',
        'course_id',
        'course_room_id',
        'teacher_id',
        'day_of_week',
        'start_time',
        'end_time',
        'duration_hours',
        'room',
    ];

    public function school(): BelongsTo
    {
        return $this->belongsTo(Schools::class, 'school_id');
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Courses::class, 'course_id');
    }

    public function courseRoom(): BelongsTo
    {
        return $this->belongsTo(CourseRoom::class, 'course_room_id');
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class, 'teacher_id');
    }
}