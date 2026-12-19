
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('procurement_reorder_rules', function (Blueprint $table) {
            $table->id();

            $table->foreignId('inventory_id')
                ->unique()
                ->constrained('inventories')
                ->cascadeOnDelete();

            $table->foreignId('procurement_vendor_id')
                ->constrained('procurement_vendors')
                ->restrictOnDelete();

            $table->integer('minimum_stock_level');
            $table->integer('reorder_quantity');
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('procurement_reorder_rules');
    }
};
