<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Course extends Model
{
    protected $fillable = [
        'code',
        'name',
        'description',
        'fee',
        'quota',
        'start_date',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
        ];
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    public function participants(): BelongsToMany
    {
        return $this->belongsToMany(Participant::class, 'enrollments')
            ->withPivot('status')
            ->withTimestamps();
    }

    public function isOpen(): bool
    {
        return $this->status === 'open';
    }

    public function registeredCount(): int
    {
        return $this->enrollments()->count();
    }

    public function remainingQuota(): int
    {
        return max(0, (int) $this->quota - $this->registeredCount());
    }

    public function hasAvailableQuota(): bool
    {
        return $this->remainingQuota() > 0;
    }
}
