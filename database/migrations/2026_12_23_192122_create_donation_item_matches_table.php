
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('donation_item_matches', function (Blueprint $table) {
            $table->id();

            $table->foreignId('donation_item_id')
                ->constrained('donation_items')
                ->cascadeOnDelete();

            $table->foreignId('wishlist_item_id')
                ->constrained('wishlist_items')
                ->cascadeOnDelete();

            $table->unsignedInteger('quantity');

            $table->timestamps();

            $table->index(['donation_item_id', 'wishlist_item_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('donation_item_matches');
    }
};
