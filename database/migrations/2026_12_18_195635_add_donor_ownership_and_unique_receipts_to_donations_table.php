
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Add user_id only if it does not already exist.
        if (!Schema::hasColumn('donations', 'user_id')) {
            Schema::table('donations', function (Blueprint $table) {
                $table->foreignId('user_id')
                    ->nullable()
                    ->after('id')
                    ->constrained('users')
                    ->nullOnDelete();
            });
        }

        // receipt_number already has a unique index
        // in the original R6 donations migration.
    }

    public function down(): void
    {
        if (Schema::hasColumn('donations', 'user_id')) {
            Schema::table('donations', function (Blueprint $table) {
                $table->dropConstrainedForeignId('user_id');
            });
        }
    }
};
