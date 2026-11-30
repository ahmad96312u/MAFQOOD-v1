<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('items', function (Blueprint $table) {
            $table->string('brand', 100)->nullable();
            $table->string('model', 100)->nullable();
            $table->string('color', 80)->nullable();
            $table->string('material', 100)->nullable();
            $table->string('item_condition', 20)->nullable();
            $table->string('district', 120)->nullable();
            $table->string('landmark', 180)->nullable();
            $table->time('event_time')->nullable();
            $table->text('circumstances')->nullable();
            $table->decimal('reward_amount', 12, 2)->nullable();
            $table->text('handover_details')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('items', function (Blueprint $table) {
            $table->dropColumn(['brand', 'model', 'color', 'material', 'item_condition', 'district', 'landmark', 'event_time', 'circumstances', 'reward_amount', 'handover_details']);
        });
    }
};
