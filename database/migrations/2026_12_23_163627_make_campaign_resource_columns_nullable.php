<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        // The columns were already made nullable in phpMyAdmin.
        // This migration records that change in Laravel's migration history.
    }

    public function down(): void
    {
        // No database changes to reverse.
    }
};
