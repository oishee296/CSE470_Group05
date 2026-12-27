
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fund_pledges', function (Blueprint $table) {
            $table->id();

            // Donor who made the pledge
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            // Funding destination
            $table->foreignId('disaster_id')
                ->nullable()
                ->constrained('disasters')
                ->nullOnDelete();

            $table->foreignId('shelter_id')
                ->nullable()
                ->constrained('shelters')
                ->nullOnDelete();

            // Payment information
            $table->decimal('amount', 12, 2);
            $table->string('transaction_id')->unique();
            $table->string('validation_id')->nullable()->unique();

            // Payment status
            $table->string('status')->default('pending');
            $table->timestamp('paid_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fund_pledges');
    }
};
