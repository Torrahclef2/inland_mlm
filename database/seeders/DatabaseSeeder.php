<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Admin;
use App\Models\Package;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create packages with new fields
        Package::firstOrCreate(
            ['name' => 'Bronze'],
            [
                'price' => 100,
                'business_volume' => 100,
                'direct_referral_bonus' => 10,
                'pair_commission' => 5,
                'capping_limit' => 100,
                'description' => 'Perfect for beginners starting their MLM journey',
                'billing_period' => 'month',
                'is_active' => true,
                'is_popular' => false,
            ]
        );

        Package::firstOrCreate(
            ['name' => 'Silver'],
            [
                'price' => 500,
                'business_volume' => 500,
                'direct_referral_bonus' => 50,
                'pair_commission' => 25,
                'capping_limit' => 500,
                'description' => 'Ideal for active members building their network',
                'billing_period' => 'month',
                'is_active' => true,
                'is_popular' => false,
            ]
        );

        Package::firstOrCreate(
            ['name' => 'Gold'],
            [
                'price' => 1000,
                'business_volume' => 1000,
                'direct_referral_bonus' => 100,
                'pair_commission' => 50,
                'capping_limit' => 1000,
                'description' => 'Most popular choice for serious entrepreneurs',
                'billing_period' => 'month',
                'is_active' => true,
                'is_popular' => true,
            ]
        );

        Package::firstOrCreate(
            ['name' => 'Platinum'],
            [
                'price' => 5000,
                'business_volume' => 5000,
                'direct_referral_bonus' => 500,
                'pair_commission' => 250,
                'capping_limit' => null,
                'description' => 'Premium membership with unlimited earning potential',
                'billing_period' => 'month',
                'is_active' => true,
                'is_popular' => false,
            ]
        );

        // Create admin in admins table
        Admin::firstOrCreate(
            ['email' => 'admin@mlm.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password'),
                'is_active' => true,
            ]
        );

        // Create root user for the binary tree
        $rootUser = User::firstOrCreate(
            ['username' => 'root'],
            [
                'name' => 'Root User',
                'email' => 'root@mlm.com',
                'password' => Hash::make('password'),
                'package_id' => 3,
                'is_active' => true,
                'activation_date' => now(),
                'wallet_balance' => 1000,
                'personal_volume' => 1000,
            ]
        );

        // Create sample users with different packages
        User::firstOrCreate(
            ['username' => 'johndoe'],
            [
                'name' => 'John Doe',
                'email' => 'john@mlm.com',
                'password' => Hash::make('password'),
                'sponsor_id' => 'root',
                'parent_id' => $rootUser->id,
                'position' => 'left',
                'package_id' => 2,
                'is_active' => true,
                'activation_date' => now(),
                'wallet_balance' => 500,
                'personal_volume' => 500,
            ]
        );

        User::firstOrCreate(
            ['username' => 'janesmith'],
            [
                'name' => 'Jane Smith',
                'email' => 'jane@mlm.com',
                'password' => Hash::make('password'),
                'sponsor_id' => 'root',
                'parent_id' => $rootUser->id,
                'position' => 'right',
                'package_id' => 3,
                'is_active' => true,
                'activation_date' => now(),
                'wallet_balance' => 750,
                'personal_volume' => 1000,
            ]
        );
    }
}
