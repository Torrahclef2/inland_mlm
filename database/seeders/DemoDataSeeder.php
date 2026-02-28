<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Package;
use App\Models\Commission;
use App\Models\Transaction;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DemoDataSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application with demo data.
     */
    public function run(): void
    {
        // Get packages
        $packages = Package::all()->keyBy('name');

        // Create root user if doesn't exist
        $root = User::firstOrCreate(
            ['username' => 'root'],
            [
                'name' => 'Root Administrator',
                'email' => 'root@mlm.com',
                'password' => Hash::make('password'),
                'package_id' => $packages['Gold']->id ?? null,
                'is_active' => true,
                'wallet_balance' => 50000,
                'commission_balance' => 25000,
                'kyc_status' => 'verified',
                'kyc_verified_at' => now(),
                'activation_date' => now(),
            ]
        );

        // Create demo users with network structure
        $demoUsers = [
            // Level 1 - Direct referrals of root
            [
                'name' => 'John Smith',
                'email' => 'john.smith@example.com',
                'username' => 'johnsmith',
                'package_id' => $packages['Platinum']->id ?? null,
                'sponsor_id' => $root->id,
                'parent_id' => $root->id,
                'position' => 'left',
                'wallet_balance' => 15000,
                'commission_balance' => 8000,
                'personal_volume' => 5000,
                'left_count' => 3,
                'right_count' => 2,
                'left_business' => 15000,
                'right_business' => 12000,
            ],
            [
                'name' => 'Sarah Johnson',
                'email' => 'sarah.johnson@example.com',
                'username' => 'sarahjohnson',
                'package_id' => $packages['Gold']->id ?? null,
                'sponsor_id' => $root->id,
                'parent_id' => $root->id,
                'position' => 'right',
                'wallet_balance' => 10000,
                'commission_balance' => 5500,
                'personal_volume' => 1000,
                'left_count' => 2,
                'right_count' => 1,
                'left_business' => 8000,
                'right_business' => 5000,
            ],
            // Level 2 - Under John
            [
                'name' => 'Michael Brown',
                'email' => 'michael.brown@example.com',
                'username' => 'michaelbrown',
                'package_id' => $packages['Gold']->id ?? null,
                'sponsor_id' => null, // Will be set below
                'parent_id' => null, // Will be set below
                'position' => 'left',
                'wallet_balance' => 8000,
                'commission_balance' => 4200,
                'personal_volume' => 1000,
            ],
            [
                'name' => 'Emily Davis',
                'email' => 'emily.davis@example.com',
                'username' => 'emilydavis',
                'package_id' => $packages['Silver']->id ?? null,
                'sponsor_id' => null,
                'parent_id' => null,
                'position' => 'right',
                'wallet_balance' => 5000,
                'commission_balance' => 2500,
                'personal_volume' => 500,
            ],
            // Level 2 - Under Sarah
            [
                'name' => 'David Wilson',
                'email' => 'david.wilson@example.com',
                'username' => 'davidwilson',
                'package_id' => $packages['Silver']->id ?? null,
                'sponsor_id' => null,
                'parent_id' => null,
                'position' => 'left',
                'wallet_balance' => 4000,
                'commission_balance' => 2000,
                'personal_volume' => 500,
            ],
            // Additional users
            [
                'name' => 'Jessica Martinez',
                'email' => 'jessica.martinez@example.com',
                'username' => 'jessicamartinez',
                'package_id' => $packages['Bronze']->id ?? null,
                'sponsor_id' => null,
                'parent_id' => null,
                'position' => 'right',
                'wallet_balance' => 2000,
                'commission_balance' => 1000,
                'personal_volume' => 100,
            ],
            [
                'name' => 'Robert Taylor',
                'email' => 'robert.taylor@example.com',
                'username' => 'roberttaylor',
                'package_id' => $packages['Bronze']->id ?? null,
                'sponsor_id' => null,
                'parent_id' => null,
                'position' => 'left',
                'wallet_balance' => 1500,
                'commission_balance' => 750,
                'personal_volume' => 100,
            ],
            [
                'name' => 'Amanda Garcia',
                'email' => 'amanda.garcia@example.com',
                'username' => 'amandagarcia',
                'package_id' => $packages['Silver']->id ?? null,
                'sponsor_id' => null,
                'parent_id' => null,
                'position' => 'right',
                'wallet_balance' => 6000,
                'commission_balance' => 3000,
                'personal_volume' => 500,
            ],
            [
                'name' => 'Christopher Lee',
                'email' => 'christopher.lee@example.com',
                'username' => 'christopherlee',
                'package_id' => $packages['Gold']->id ?? null,
                'sponsor_id' => null,
                'parent_id' => null,
                'position' => 'left',
                'wallet_balance' => 12000,
                'commission_balance' => 6000,
                'personal_volume' => 1000,
            ],
        ];

        // Create users and maintain references
        $createdUsers = [];
        $johnUser = null;
        $sarahUser = null;

        foreach ($demoUsers as $key => $userData) {
            // Get sponsor
            if ($key === 0) {
                $userData['sponsor_id'] = $root->id;
                $johnUser = User::firstOrCreate(
                    ['email' => $userData['email']],
                    array_merge($userData, ['is_active' => true, 'password' => Hash::make('password')])
                );
                $createdUsers['john'] = $johnUser;
            } elseif ($key === 1) {
                $userData['sponsor_id'] = $root->id;
                $sarahUser = User::firstOrCreate(
                    ['email' => $userData['email']],
                    array_merge($userData, ['is_active' => true, 'password' => Hash::make('password')])
                );
                $createdUsers['sarah'] = $sarahUser;
            } elseif ($key === 2 || $key === 3) {
                // Under John
                $userData['sponsor_id'] = $johnUser->id;
                $userData['parent_id'] = $johnUser->id;
                $user = User::firstOrCreate(
                    ['email' => $userData['email']],
                    array_merge($userData, ['is_active' => true, 'password' => Hash::make('password')])
                );
                $createdUsers["user_$key"] = $user;
            } elseif ($key === 4) {
                // Under Sarah
                $userData['sponsor_id'] = $sarahUser->id;
                $userData['parent_id'] = $sarahUser->id;
                $user = User::firstOrCreate(
                    ['email' => $userData['email']],
                    array_merge($userData, ['is_active' => true, 'password' => Hash::make('password')])
                );
                $createdUsers["user_$key"] = $user;
            } else {
                // Random sponsor
                $randomSponsor = collect([$root, $johnUser, $sarahUser])->random();
                $userData['sponsor_id'] = $randomSponsor->id;
                $userData['parent_id'] = $randomSponsor->id;
                $user = User::firstOrCreate(
                    ['email' => $userData['email']],
                    array_merge($userData, ['is_active' => true, 'password' => Hash::make('password')])
                );
                $createdUsers["user_$key"] = $user;
            }
        }

        // Create sample transactions
        $this->createDemoTransactions($createdUsers, $root);

        // Create sample commissions
        $this->createDemoCommissions($createdUsers, $root);
    }

    /**
     * Create demo transactions
     */
    private function createDemoTransactions($users, $root)
    {
        $transactionTypes = ['package_purchase', 'commission_income', 'wallet_deposit', 'withdrawal'];
        $statuses = ['completed', 'pending', 'processing'];

        foreach ($users as $user) {
            // Create 3-5 transactions per user
            $count = rand(3, 5);
            for ($i = 0; $i < $count; $i++) {
                $type = $transactionTypes[array_rand($transactionTypes)];
                $status = $statuses[array_rand($statuses)];

                $amount = match ($type) {
                    'package_purchase' => rand(100, 5000),
                    'commission_income' => rand(10, 500),
                    'wallet_deposit' => rand(50, 1000),
                    'withdrawal' => rand(50, 500),
                };

                Transaction::firstOrCreate(
                    [
                        'user_id' => $user->id,
                        'type' => $type,
                        'reference_id' => Str::random(12),
                    ],
                    [
                        'amount' => $amount,
                        'status' => $status,
                        'description' => ucfirst(str_replace('_', ' ', $type)),
                        'payment_method' => rand(0, 1) ? 'bank_transfer' : 'wallet',
                        'created_at' => now()->subDays(rand(1, 60)),
                    ]
                );
            }
        }

        // Admin transactions
        for ($i = 0; $i < 10; $i++) {
            Transaction::firstOrCreate(
                [
                    'user_id' => $root->id,
                    'type' => 'commission_income',
                    'reference_id' => Str::random(12),
                ],
                [
                    'amount' => rand(500, 5000),
                    'status' => 'completed',
                    'description' => 'Commission from downline',
                    'payment_method' => 'internal',
                    'created_at' => now()->subDays(rand(1, 60)),
                ]
            );
        }
    }

    /**
     * Create demo commissions
     */
    private function createDemoCommissions($users, $root)
    {
        foreach ($users as $user) {
            // Create commission records
            for ($level = 1; $level <= 3; $level++) {
                Commission::firstOrCreate(
                    [
                        'user_id' => $user->id,
                        'level' => $level,
                    ],
                    [
                        'amount' => rand(100, 1000) * $level,
                        'source_user_id' => collect($users)->random()->id,
                        'commission_type' => $level === 1 ? 'direct_referral' : 'indirect',
                        'status' => 'completed',
                        'date' => now()->subDays(rand(1, 30)),
                    ]
                );
            }
        }
    }
}
