
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('corporate_profiles', function (Blueprint $table) {
            $table->id();

            // Connect this company profile to its user account.
            $table->foreignId('user_id')
                  ->unique()
                  ->constrained('users')
                  ->cascadeOnDelete();

            $table->string('company_name');
            $table->text('company_address');
            $table->string('tax_identification_number')->unique();
            $table->string('contact_person');
            $table->string('contact_phone', 30);

            // New applications must be approved by an admin.
            $table->string('status')->default('pending');

            // Record which admin reviewed the application.
            $table->foreignId('reviewed_by')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            $table->timestamp('reviewed_at')->nullable();
            $table->text('rejection_reason')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('corporate_profiles');
    }
};
