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
        Schema::create('manual_payment_methods', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // e.g., "Bank Transfer", "Crypto Wallet"
            $table->string('type'); // bank, crypto, check, wire, momo, etc.
            $table->text('description')->nullable();
            $table->longText('details')->nullable(); // JSON field for flexible data like bank account, wallet address, etc.
            $table->text('instructions')->nullable(); // How to pay using this method
            $table->string('account_holder')->nullable();
            $table->string('account_number')->nullable();
            $table->string('bank_name')->nullable();
            $table->string('bank_code')->nullable();
            $table->string('ifsc_code')->nullable();
            $table->string('swift_code')->nullable();
            $table->string('routing_number')->nullable();
            $table->string('crypto_address')->nullable(); // For crypto payments
            $table->string('crypto_currency')->nullable(); // BTC, ETH, etc.
            $table->string('momo_number')->nullable(); // For mobile money
            $table->string('momo_provider')->nullable(); // M-Pesa, Airtel Money, etc.
            $table->boolean('is_active')->default(true);
            $table->integer('display_order')->default(0);
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('manual_payment_methods');
    }
};
