<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    public const ROLE_STUDENT = 'student';

    public const ROLE_TUTOR = 'tutor';

    public const ROLE_ADVISER = 'adviser';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_active',
        'headline',
        'bio',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_active' => 'boolean',
    ];

    /**
     * Check the account role against one or more allowed roles.
     */
    public function hasRole(string ...$roles): bool
    {
        return in_array($this->role, $roles, true);
    }

    public function isStudent(): bool
    {
        return $this->hasRole(self::ROLE_STUDENT);
    }

    public function isTutor(): bool
    {
        return $this->hasRole(self::ROLE_TUTOR);
    }

    public function isAdviser(): bool
    {
        return $this->hasRole(self::ROLE_ADVISER);
    }

    /**
     * Two-letter monogram used in tutor cards, e.g. "Maria Santos" => "MS".
     */
    public function initials(): string
    {
        $parts = preg_split('/\s+/', trim($this->name)) ?: [];
        $first = $parts[0] ?? '';
        $last = count($parts) > 1 ? $parts[count($parts) - 1] : '';

        return mb_strtoupper(mb_substr($first, 0, 1).mb_substr($last, 0, 1));
    }

    /**
     * Only active accounts and active subjects are shown in search results.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Subjects a tutor teaches (many-to-many through tutor_subjects).
     */
    public function subjects(): BelongsToMany
    {
        return $this->belongsToMany(Subject::class, 'tutor_subjects', 'tutor_id', 'subject_id')
            ->withTimestamps();
    }

    public function tutorSubjects(): HasMany
    {
        return $this->hasMany(TutorSubject::class, 'tutor_id');
    }

    public function availabilitySlots(): HasMany
    {
        return $this->hasMany(AvailabilitySlot::class, 'tutor_id');
    }

    public function bookingRequestsAsStudent(): HasMany
    {
        return $this->hasMany(BookingRequest::class, 'student_id');
    }

    public function bookingRequestsAsTutor(): HasMany
    {
        return $this->hasMany(BookingRequest::class, 'tutor_id');
    }

    public function sessionsAsStudent(): HasMany
    {
        return $this->hasMany(Session::class, 'student_id');
    }

    public function sessionsAsTutor(): HasMany
    {
        return $this->hasMany(Session::class, 'tutor_id');
    }

    public function ratingsGiven(): HasMany
    {
        return $this->hasMany(Rating::class, 'student_id');
    }

    public function ratingsReceived(): HasMany
    {
        return $this->hasMany(Rating::class, 'tutor_id');
    }

    /**
     * Badges this student has earned from finished sessions.
     */
    public function badges(): HasMany
    {
        return $this->hasMany(StudentBadge::class, 'student_id');
    }
}
