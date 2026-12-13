<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AcademicTerm extends Model
{
    use HasFactory;

    protected $fillable = [
        'school_id',
        'name',
        'year',
        'starts_at',
        'ends_at',
        'is_active',
    ];

    protected $casts = [
        'starts_at' => 'date',
        'ends_at' => 'date',
        'is_active' => 'boolean',
    ];

    public function school()
    {
        return $this->belongsTo(Schools::class, 'school_id');
    }

    public function isExpired(): bool
    {
        return $this->ends_at !== null &&$this->ends_at->endOfDay()->isPast();
    }

    public function scopeForSchool($query, int$schoolId)
    {
        return $query->where('school_id',$schoolId);
    }

    public static function syncExpiredTermsForSchool(int $schoolId): void
    {
        static::where('school_id', $schoolId)
            ->where('is_active', true)
            ->whereNotNull('ends_at')
            ->whereDate('ends_at', '<', now()->toDateString())
            ->update(['is_active' => false]);
    }
}