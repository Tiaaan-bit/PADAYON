<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('therapist_weekly_assignments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('therapist_id')
                ->constrained('therapists')
                ->cascadeOnDelete();

            $table->unsignedSmallInteger('year');
            $table->unsignedTinyInteger('month');
            $table->unsignedTinyInteger('week_number');

            $table->timestamps();

            $table->unique(
                ['therapist_id', 'year', 'month', 'week_number'],
                'therapist_weekly_assignment_unique'
            );

            $table->index(
                ['year', 'month', 'week_number'],
                'therapist_weekly_assignment_period_index'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('therapist_weekly_assignments');
    }
};
