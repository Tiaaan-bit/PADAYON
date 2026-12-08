<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('therapist_feedback', function (Blueprint $table) {
            // Create a separate index so the user_id foreign key
            // no longer depends on the old composite unique index.
            $table->index('user_id', 'therapist_feedback_user_id_index');
        });

        Schema::table('therapist_feedback', function (Blueprint $table) {
            // Remove the old restriction:
            // One feedback per customer per therapist.
            $table->dropUnique('therapist_feedback_user_id_therapist_id_unique');

            // New restriction:
            // One feedback per appointment.
            $table->unique('appointment_id');
        });
    }

    public function down(): void
    {
        Schema::table('therapist_feedback', function (Blueprint $table) {
            // Remove the appointment restriction.
            $table->dropUnique('therapist_feedback_appointment_id_unique');

            // Restore the old customer index restriction.
            $table->unique(['user_id', 'therapist_id'], 'therapist_feedback_user_id_therapist_id_unique');

            // Remove the separate user_id index.
            $table->dropIndex('therapist_feedback_user_id_index');
        });
    }
};
