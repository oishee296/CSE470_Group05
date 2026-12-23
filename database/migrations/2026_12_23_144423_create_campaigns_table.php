<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('campaigns', function (Blueprint $table) {
            $table->id();

            // User who created the campaign
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            // Disaster and affected zone
            $table->foreignId('disaster_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('zone_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('title');
            $table->text('description');

            // Resource being collected
            $table->string('resource_name');
            $table->unsignedInteger('target_quantity');
            $table->string('unit');

            $table->date('deadline');

            $table->enum('status', [
                'active',
                'completed',
                'cancelled'
            ])->default('active');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('campaigns');
    }
};
