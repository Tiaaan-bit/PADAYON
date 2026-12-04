<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->string('therapist_change_status')->nullable()->after('therapist_id');

            $table->text('therapist_change_reason')->nullable()->after('therapist_change_status');

            $table->timestamp('therapist_change_requested_at')->nullable()->after('therapist_change_reason');

            $table->timestamp('therapist_change_responded_at')->nullable()->after('therapist_change_requested_at');
        });
    }

    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropColumn(['therapist_change_status', 'therapist_change_reason', 'therapist_change_requested_at', 'therapist_change_responded_at']);
        });
    }
};
