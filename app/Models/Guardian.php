<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Guardian extends Model
{
    protected $fillable = [
        'school_id',
        'user_id',
        'guardian_name',
        'phone',
        'relationship',
        'address',
    ];

    public function school(): BelongsTo
    {
        return $this->belongsTo(Schools::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

   public function students()
{
    return $this->belongsToMany(Student::class, 'guardian_student');
}
}