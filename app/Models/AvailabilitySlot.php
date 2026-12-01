<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class AvailabilitySlot extends Model
{
    protected $fillable = [
        'tutor_id',
        'starts_at',
        'ends_at',
        'is_booked',
    ];

    protected $casts = [
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'is_booked' => 'boolean',
    ];

    public function tutor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'tutor_id');
    }

    public function bookingRequests(): HasMany
    {
        return $this->hasMany(BookingRequest::class);
    }

    public function session(): HasOne
    {
        return $this->hasOne(Session::class);
    }

    /**
     * Slots a student can still request.
     */
    public function scopeOpen(Builder $query): Builder
    {
        return $query->where('is_booked', false)->where('starts_at', '>', now());
    }

    public function isOpen(): bool
    {
        return ! $this->is_booked && $this->starts_at->isFuture();
    }
}
