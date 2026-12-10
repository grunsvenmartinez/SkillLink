<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Badges a student has earned. One row per completed session, so the row
     * keeps the proof: subject, tutor, date and time, and a reference code.
     */
    public function up(): void
    {
        Schema::create('student_badges', function (Blueprint $table) {
            $table->id();
            $table->foreignId('badge_id')->constrained('badges')->restrictOnDelete();
            $table->foreignId('student_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('tutor_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('subject_id')->constrained('subjects')->restrictOnDelete();
            $table->foreignId('session_id')->unique()->constrained('sessions')->restrictOnDelete();
            $table->string('reference', 40)->nullable()->unique();
            $table->timestamp('awarded_at');
            $table->timestamps();

            $table->index(['student_id', 'awarded_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_badges');
    }
};
