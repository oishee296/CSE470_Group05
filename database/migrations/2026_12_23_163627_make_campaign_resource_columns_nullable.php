
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('campaigns', function (Blueprint $table) {
            $table->string('resource_name')->nullable()->change();

            $table->unsignedInteger('target_quantity')->nullable()->change();

            $table->string('unit')->nullable()->change();
        });
    }

    public function down(): void
    {
        // Keep these columns nullable.
        // Existing campaigns may already contain NULL values.
    }
};
