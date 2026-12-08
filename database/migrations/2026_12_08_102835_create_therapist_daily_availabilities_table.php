<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('therapist_daily_availabilities', function (Blueprint $table) {
            $table->id();

            $table->foreignId('therapist_id')->constrained('therapists')->cascadeOnDelete();

            $table->date('availability_date');

            $table->enum('status', ['available', 'unavailable'])->default('available');

            $table->timestamps();

            $table->unique(['therapist_id', 'availability_date'], 'therapist_daily_availability_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('therapist_daily_availabilities');
    }
};
