
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('disasters', function (Blueprint $table) {
            $table->decimal('funding_goal', 12, 2)
                ->default(100000)
                ->after('status');
        });

        Schema::table('shelters', function (Blueprint $table) {
            $table->decimal('funding_goal', 12, 2)
                ->default(50000)
                ->after('is_active');
        });
    }

    public function down(): void
    {
        Schema::table('disasters', function (Blueprint $table) {
            $table->dropColumn('funding_goal');
        });

        Schema::table('shelters', function (Blueprint $table) {
            $table->dropColumn('funding_goal');
        });
    }
};
