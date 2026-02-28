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
        Schema::table('users', function (Blueprint $table) {
            // KYC Status
            $table->enum('kyc_status', ['pending', 'verified', 'rejected'])->default('pending')->after('is_active');
            $table->text('kyc_rejection_reason')->nullable()->after('kyc_status');
            
            // Identity Verification
            $table->string('id_type')->nullable()->after('kyc_rejection_reason'); // passport, national_id, drivers_license
            $table->string('id_number')->nullable()->after('id_type');
            $table->string('id_front_image')->nullable()->after('id_number');
            $table->string('id_back_image')->nullable()->after('id_front_image');
            $table->string('selfie_image')->nullable()->after('id_back_image');
            
            // Personal Details
            $table->date('date_of_birth')->nullable()->after('selfie_image');
            $table->string('country')->nullable()->after('date_of_birth');
            $table->string('state')->nullable()->after('country');
            $table->string('city')->nullable()->after('state');
            $table->string('postal_code')->nullable()->after('city');
            
            // Bank Details
            $table->string('bank_name')->nullable()->after('postal_code');
            $table->string('bank_account_name')->nullable()->after('bank_name');
            $table->string('bank_account_number')->nullable()->after('bank_account_name');
            $table->string('bank_swift_code')->nullable()->after('bank_account_number');
            $table->string('bank_iban')->nullable()->after('bank_swift_code');
            
            // Crypto Payout Details
            $table->string('crypto_type')->nullable()->after('bank_iban'); // BTC, ETH, USDT, etc
            $table->string('crypto_wallet_address')->nullable()->after('crypto_type');
            $table->string('crypto_network')->nullable()->after('crypto_wallet_address'); // ERC20, TRC20, etc
            
            // Timestamps for KYC
            $table->timestamp('kyc_submitted_at')->nullable()->after('crypto_network');
            $table->timestamp('kyc_verified_at')->nullable()->after('kyc_submitted_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'kyc_status', 'kyc_rejection_reason', 'id_type', 'id_number',
                'id_front_image', 'id_back_image', 'selfie_image',
                'date_of_birth', 'country', 'state', 'city', 'postal_code',
                'bank_name', 'bank_account_name', 'bank_account_number',
                'bank_swift_code', 'bank_iban',
                'crypto_type', 'crypto_wallet_address', 'crypto_network',
                'kyc_submitted_at', 'kyc_verified_at'
            ]);
        });
    }
};
