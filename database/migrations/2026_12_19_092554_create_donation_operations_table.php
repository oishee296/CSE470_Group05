<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('donation_operations', function (Blueprint $table) {
            $table->id();
            $table->string('donor_name');
            $table->string('donation_type');
            $table->string('resource_name');
            $table->unsignedInteger('quantity');
            $table->date('donation_date');
            $table->string('status');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('donation_operations');
    }
};
