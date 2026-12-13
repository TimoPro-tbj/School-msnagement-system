<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Announcement extends Model
{
    protected $fillable = ['message', 'school_id'];

    public function school(): BelongsTo
    {
        return $this->belongsTo(Schools::class);
    }
}
