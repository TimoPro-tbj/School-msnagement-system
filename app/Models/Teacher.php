<?php

namespace App\Models;

use App\Models\Schools;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Casts\AsArrayObject;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;


class Teacher extends Model
{
    protected $fillable = [
        'teacher_name',
        'school_id',
        'user_id',
        'course_id',
        'staff_id',
        'image_path',
    ];

    public function school(): BelongsTo
    {
        return $this->belongsTo(Schools::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }


    public function course(): BelongsTo
    {
        return $this->belongsTo(Courses::class, 'course_id');
    }

    public function courseRoom(): BelongsTo
    {
        return $this->belongsTo(CourseRoom::class, 'course_room_id');
    }

    public function courseRooms(): HasMany
    {
        return $this->hasMany(CourseRoom::class, 'class_teacher_id');
    }
}