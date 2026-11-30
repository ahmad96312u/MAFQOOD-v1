<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('items', function (Blueprint $table) {
            $table->string('verification_question', 500)->nullable();
            $table->string('whatsapp_phone', 16)->nullable();
        });
        Schema::create('ownership_claims', function (Blueprint $table) {
            $table->id();
            $table->foreignId('item_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('question', 500);
            $table->text('answer');
            $table->string('status', 20)->default('pending');
            $table->string('decision_note', 500)->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
            $table->unique(['item_id', 'user_id']);
            $table->index(['item_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ownership_claims');
        Schema::table('items', fn (Blueprint $table) => $table->dropColumn(['verification_question', 'whatsapp_phone']));
    }
};
