<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('campaign_item_contributions', function (Blueprint $table) {
            $table->index(
                ['campaign_item_id', 'donation_item_id'],
                'camp_contrib_item_donation_idx'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('campaign_item_contributions');
    }
};