
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('fund_pledges', function (Blueprint $table) {
            $table->string('customer_name')->after('amount');
            $table->string('customer_email')->after('customer_name');
            $table->string('customer_phone', 30)->after('customer_email');
            $table->string('customer_address')->after('customer_phone');
            $table->string('customer_city')->default('Dhaka')->after('customer_address');
            $table->string('customer_postcode', 20)->default('1000')->after('customer_city');
            $table->string('customer_country')->default('Bangladesh')->after('customer_postcode');
        });
    }

    public function down(): void
    {
        Schema::table('fund_pledges', function (Blueprint $table) {
            $table->dropColumn([
                'customer_name',
                'customer_email',
                'customer_phone',
                'customer_address',
                'customer_city',
                'customer_postcode',
                'customer_country',
            ]);
        });
    }
};
