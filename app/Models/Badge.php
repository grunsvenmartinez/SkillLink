<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Badge extends Model
{
    protected $fillable = [
        'subject_id',
        'code',
        'name',
        'description',
    ];

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    /**
     * Rows for every student who has earned this badge.
     */
    public function awards(): HasMany
    {
        return $this->hasMany(StudentBadge::class);
    }

    /**
     * The badge for a subject, created the first time it is needed.
     *
     * One badge per subject keeps the shelf simple: the same "IT210" badge is
     * given to every student who finishes an IT210 session, and each student's
     * row in student_badges records which tutor gave it and when.
     */
    public static function forSubject(Subject $subject): self
    {
        return static::firstOrCreate(
            ['subject_id' => $subject->id],
            [
                'code' => 'BDG-'.$subject->course_code,
                'name' => $subject->name.' Session Badge',
                'description' => 'Earned by finishing a SkillLink tutoring session in '
                    .$subject->name.' ('.$subject->course_code.').',
            ]
        );
    }
}
