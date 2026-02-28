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
        // Add withdrawal settings to settings table if they don't exist
        // This will be handled via Setting::set() in the application
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
