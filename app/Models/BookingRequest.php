<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class BookingRequest extends Model
{
    public const STATUS_PENDING = 'pending';

    public const STATUS_ACCEPTED = 'accepted';

    public const STATUS_DECLINED = 'declined';

    public const STATUS_CANCELLED = 'cancelled';

    protected $fillable = [
        'student_id',
        'tutor_id',
        'subject_id',
        'availability_slot_id',
        'status',
        'note',
        'responded_at',
    ];

    protected $casts = [
        'responded_at' => 'datetime',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function tutor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'tutor_id');
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    public function availabilitySlot(): BelongsTo
    {
        return $this->belongsTo(AvailabilitySlot::class);
    }

    /**
     * The session created when the tutor accepts.
     */
    public function session(): HasOne
    {
        return $this->hasOne(Session::class);
    }

    /**
     * The chat between the student and the tutor. Only an accepted request
     * opens one.
     */
    public function messages(): HasMany
    {
        return $this->hasMany(Message::class);
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function isAccepted(): bool
    {
        return $this->status === self::STATUS_ACCEPTED;
    }

    /**
     * True when the given user is either the student or the tutor here.
     */
    public function involves(User $user): bool
    {
        $id = (int) $user->getKey();

        return (int) $this->student_id === $id || (int) $this->tutor_id === $id;
    }

    /**
     * The person on the other side of the conversation.
     */
    public function otherParty(User $user): User
    {
        return (int) $this->student_id === (int) $user->getKey() ? $this->tutor : $this->student;
    }
}
