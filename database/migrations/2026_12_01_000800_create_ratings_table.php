<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ratings', function (Blueprint $table) {
            $table->id();
            // The unique index is what makes "one rating per completed session"
            // a database rule, not just a controller check.
            $table->foreignId('session_id')->constrained('sessions')->restrictOnDelete();
            $table->foreignId('student_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('tutor_id')->constrained('users')->restrictOnDelete();
            $table->unsignedTinyInteger('score');
            $table->text('comment')->nullable();
            $table->timestamps();

            $table->unique('session_id');
            $table->index('tutor_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ratings');
    }
};
