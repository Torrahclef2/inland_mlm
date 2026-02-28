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
        Schema::table('transactions', function (Blueprint $table) {
            // Add new fields
            $table->enum('status', ['pending', 'completed', 'failed', 'cancelled'])->default('pending')->after('description');
            $table->string('payment_method')->nullable()->after('status');
            
            // Modify existing type field to include more types
            $table->dropColumn('type');
        });
        
        Schema::table('transactions', function (Blueprint $table) {
            $table->enum('type', ['deposit', 'withdrawal', 'commission', 'package_purchase', 'credit', 'debit'])->after('user_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn(['status', 'payment_method']);
        });
    }
};
