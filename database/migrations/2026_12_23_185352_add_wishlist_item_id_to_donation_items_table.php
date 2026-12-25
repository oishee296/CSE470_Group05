<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('donation_items', function (Blueprint $table) {
            $table->foreignId('wishlist_item_id')
                ->nullable()
                ->after('donation_id')
                ->constrained('wishlist_items')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('donation_items', function (Blueprint $table) {
            $table->dropConstrainedForeignId('wishlist_item_id');
        });
    }
};