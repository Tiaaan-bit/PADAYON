
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customer_ai_messages', function (Blueprint $table) {
            $table->id();

            $table->foreignId('customer_ai_conversation_id')
                ->constrained('customer_ai_conversations')
                ->cascadeOnDelete();

            $table->string('role', 20);
            $table->longText('content');

            $table->timestamps();

            $table->index(
                ['customer_ai_conversation_id', 'created_at'],
                'ai_messages_conversation_created_idx'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customer_ai_messages');
    }
};
