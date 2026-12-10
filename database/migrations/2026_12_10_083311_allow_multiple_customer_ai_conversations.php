<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('customer_ai_conversations', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropUnique('customer_ai_conversations_user_id_unique');

            $table->index('user_id', 'ai_conversations_user_id_idx');

            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('customer_ai_conversations', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropIndex('ai_conversations_user_id_idx');

            $table->unique('user_id');
        });
    }
};
