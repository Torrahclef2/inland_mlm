<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Migrate existing users with packages to package_subscriptions table
        DB::statement("
            INSERT INTO package_subscriptions (user_id, package_id, amount_paid, status, activated_at, is_first_purchase, created_at, updated_at)
            SELECT 
                id as user_id,
                package_id,
                (SELECT price FROM packages WHERE packages.id = users.package_id) as amount_paid,
                'active' as status,
                COALESCE(activation_date, created_at) as activated_at,
                1 as is_first_purchase,
                created_at,
                updated_at
            FROM users
            WHERE package_id IS NOT NULL
            AND NOT EXISTS (
                SELECT 1 FROM package_subscriptions 
                WHERE package_subscriptions.user_id = users.id
            )
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove migrated subscription records
        DB::statement("
            DELETE FROM package_subscriptions 
            WHERE is_first_purchase = 1
        ");
    }
};
