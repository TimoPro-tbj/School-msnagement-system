<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Casts\AsArrayObject;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;


class Courses extends Model
{
    protected $fillable = [
        'course_name',
        'school_id',
    ];

    public function school(): BelongsTo
    {
        return $this->belongsTo(Schools::class);
    }

    public function students()
{
    return $this->hasMany(Student::class, 'course_id');
}

public function teachers()
{
    return $this->hasMany(Teacher::class, 'course_id');
}
public function rooms(): HasMany
    {
        return $this->hasMany(CourseRoom::class, 'course_id');
    }
}