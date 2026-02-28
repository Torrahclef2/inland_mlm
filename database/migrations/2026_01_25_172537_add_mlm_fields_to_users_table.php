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
            $table->enum('role', ['admin', 'user'])->default('user')->after('email');
            $table->string('username')->unique()->nullable()->after('name');
            $table->string('sponsor_id')->nullable()->after('username');
            $table->unsignedBigInteger('parent_id')->nullable()->after('sponsor_id');
            $table->enum('position', ['left', 'right'])->nullable()->after('parent_id');
            $table->unsignedBigInteger('package_id')->nullable()->after('position');
            $table->decimal('wallet_balance', 15, 2)->default(0)->after('package_id');
            $table->decimal('commission_balance', 15, 2)->default(0)->after('wallet_balance');
            $table->integer('left_count')->default(0)->after('commission_balance');
            $table->integer('right_count')->default(0)->after('left_count');
            $table->decimal('left_business', 15, 2)->default(0)->after('right_count');
            $table->decimal('right_business', 15, 2)->default(0)->after('left_business');
            $table->boolean('is_active')->default(true)->after('right_business');
            $table->string('phone')->nullable()->after('is_active');
            $table->text('address')->nullable()->after('phone');
            $table->date('activation_date')->nullable()->after('address');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'role', 'username', 'sponsor_id', 'parent_id', 'position', 'package_id',
                'wallet_balance', 'commission_balance', 'left_count', 'right_count',
                'left_business', 'right_business', 'is_active', 'phone', 'address', 'activation_date'
            ]);
        });
    }
};
