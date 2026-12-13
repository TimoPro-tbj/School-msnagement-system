<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Librarian extends Model
{
    use HasFactory;

    protected $fillable = [
        'school_id',
        'user_id',
        'staff_number',
        'name',
        'email',
        'phone',
        'shift',
        'status',
    ];

    public function school()
    {
        return $this->belongsTo(Schools::class, 'school_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function dutyDays()
    {
        return $this->hasMany(LibrarianDutyDay::class, 'librarian_id');
    }
}