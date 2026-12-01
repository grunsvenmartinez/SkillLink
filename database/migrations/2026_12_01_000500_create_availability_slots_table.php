<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('availability_slots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tutor_id')->constrained('users')->restrictOnDelete();
            $table->dateTime('starts_at');
            $table->dateTime('ends_at');
            $table->boolean('is_booked')->default(false);
            $table->timestamps();

            // One tutor cannot open two slots with the same start time. Combined
            // with the row lock in the accept transaction, this is what stops a
            // single slot from being sold twice.
            $table->unique(['tutor_id', 'starts_at']);
            $table->index(['starts_at', 'is_booked']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('availability_slots');
    }
};
