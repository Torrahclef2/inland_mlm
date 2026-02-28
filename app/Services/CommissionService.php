<?php

namespace App\Services;

use App\Models\User;
use App\Models\Commission;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;

/**
 * Commission Service - Handles MLM Commission Logic
 * 
 * COMMISSION FLOW (Option 1 - Lock Until Active):
 * 
 * SCENARIO 1: Active User Refers New Member
 * - Silver user (active) refers Gold member → Gets $100 (Gold's bonus) ✓ Credited immediately
 * 
 * SCENARIO 2: Free User Refers Paid Member  
 * - Free user refers Gold member → Gets $100 but LOCKED as 'pending' status
 * - Commission appears in their account but NOT credited to wallet
 * - User receives notification about locked commission
 * - When free user activates package → All pending commissions released to wallet
 * 
 * SCENARIO 3: Pair Matching
 * - Only active package holders can earn pair commissions
 * - Free users cannot earn from binary matching
 * 
 * VOLUME TRACKING (PV/BV System):
 * 
 * Personal Volume (PV):
 * - The total BV of packages a user personally purchases
 * - Stored in users.personal_volume field
 * - Example: User buys Gold ($1000, 1000 BV) → PV = 1000
 * - If user upgrades to Platinum (+$4000, +5000 BV) → PV = 6000
 * 
 * Business Volume (BV):
 * - Left Leg BV (users.left_business) - Total BV from left downline
 * - Right Leg BV (users.right_business) - Total BV from right downline
 * - Flows upward to all ancestors in the binary tree
 * - Used for calculating pair matching commissions
 * 
 * BV Allocation Flow:
 * 1. User purchases package with BV value
 * 2. BV added to user's personal_volume
 * 3. If user has parent_id and position:
 *    - BV added to parent's left_business or right_business
 *    - Parent checks for new pair qualifications
 *    - BV flows recursively to all ancestors
 * 
 * Group Volume (GV):
 * - Total = PV + Left BV + Right BV
 * - Represents entire network volume
 * 
 * COMMISSION STATUSES:
 * - 'pending' = Locked, waiting for user to activate package
 * - 'approved' = Active, credited to wallet
 * - 'paid' = Withdrawn/transferred out
 */
class CommissionService
{
    protected $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }
    /**
     * Process direct referral bonus
     * If sponsor has no active package, commission is locked as 'pending'
     */
    public function processDirectReferralBonus($newUserId, $sponsorUsername)
    {
        $newUser = User::with('package')->find($newUserId);
        $sponsor = User::with('package')->where('username', $sponsorUsername)->first();

        if (!$newUser || !$sponsor || !$newUser->package) {
            return false;
        }

        $bonusAmount = $newUser->package->direct_referral_bonus;

        if ($bonusAmount <= 0) {
            return false;
        }

        // Check if sponsor has an active package
        $sponsorHasActivePackage = $sponsor->package_id !== null && $sponsor->package !== null;
        $commissionStatus = $sponsorHasActivePackage ? 'approved' : 'pending';

        DB::transaction(function () use ($sponsor, $newUser, $bonusAmount, $commissionStatus, $sponsorHasActivePackage) {
            // Create commission record
            Commission::create([
                'user_id' => $sponsor->id,
                'from_user_id' => $newUser->id,
                'type' => 'direct_referral',
                'amount' => $bonusAmount,
                'description' => 'Direct referral bonus from ' . $newUser->username . ($commissionStatus === 'pending' ? ' (Locked - Activate package to unlock)' : ''),
                'status' => $commissionStatus
            ]);

            // Only credit wallet if sponsor has active package
            if ($sponsorHasActivePackage) {
                // Update sponsor's wallet
                $balanceBefore = $sponsor->commission_balance;
                $sponsor->increment('commission_balance', $bonusAmount);
                
                // Create transaction record
                Transaction::create([
                    'user_id' => $sponsor->id,
                    'type' => 'credit',
                    'amount' => $bonusAmount,
                    'transaction_type' => 'direct_referral_bonus',
                    'description' => 'Direct referral bonus from ' . $newUser->username,
                    'reference' => 'DR-' . $newUser->id,
                    'balance_before' => $balanceBefore,
                    'balance_after' => $balanceBefore + $bonusAmount
                ]);

                // Send notification for approved commission
                $this->notificationService->notifyCommissionEarned(
                    $sponsor->id,
                    $bonusAmount,
                    $newUser->username
                );
            } else {
                // Notify user about locked commission
                $this->notificationService->notifyLockedCommission(
                    $sponsor->id,
                    $bonusAmount,
                    'Activate your package to unlock this commission'
                );
            }
        });

        return true;
    }

    /**
     * Check and process pair matching bonus
     * Only active package holders can earn pair commissions
     */
    public function checkAndProcessPairBonus($userId)
    {
        $user = User::with('package')->find($userId);

        if (!$user || !$user->package_id || !$user->package) {
            return false;
        }

        // Calculate available pairs
        $pairs = min($user->left_count, $user->right_count);
        
        // Get already paid pairs (you might want to track this separately)
        $paidPairs = Commission::where('user_id', $user->id)
            ->where('type', 'pair_matching')
            ->count();

        $newPairs = $pairs - $paidPairs;

        if ($newPairs <= 0) {
            return false;
        }

        $pairCommission = $user->package->pair_commission;
        $totalBonus = $newPairs * $pairCommission;

        // Check capping limit
        if ($user->package->capping_limit) {
            $todayEarnings = Commission::where('user_id', $user->id)
                ->whereDate('created_at', today())
                ->sum('amount');

            $remainingCap = $user->package->capping_limit - $todayEarnings;
            
            if ($remainingCap <= 0) {
                return false;
            }

            $totalBonus = min($totalBonus, $remainingCap);
        }

        DB::transaction(function () use ($user, $totalBonus, $newPairs) {
            // Create commission for each pair
            for ($i = 0; $i < $newPairs; $i++) {
                Commission::create([
                    'user_id' => $user->id,
                    'type' => 'pair_matching',
                    'amount' => $user->package->pair_commission,
                    'description' => 'Pair matching bonus',
                    'status' => 'approved'
                ]);
            }

            // Update user's wallet
            $balanceBefore = $user->commission_balance;
            $user->increment('commission_balance', $totalBonus);

            // Create transaction record
            Transaction::create([
                'user_id' => $user->id,
                'type' => 'credit',
                'amount' => $totalBonus,
                'transaction_type' => 'pair_matching_bonus',
                'description' => $newPairs . ' pair(s) matched',
                'reference' => 'PM-' . time(),
                'balance_before' => $balanceBefore,
                'balance_after' => $balanceBefore + $totalBonus
            ]);
        });

        return true;
    }

    /**
     * Update business volume in upline
     */
    public function updateBusinessVolume($userId, $amount, $position)
    {
        $user = User::find($userId);

        if (!$user || !$user->parent_id) {
            return;
        }

        $parent = User::find($user->parent_id);
        
        if (!$parent) {
            return;
        }

        // Update parent's business volume based on position
        if ($position === 'left') {
            $parent->increment('left_business', $amount);
        } else {
            $parent->increment('right_business', $amount);
        }

        // Check if parent qualifies for pair bonus
        $this->checkAndProcessPairBonus($parent->id);

        // Recursively update ancestors
        if ($parent->parent_id) {
            $this->updateBusinessVolume($parent->id, $amount, $parent->position);
        }
    }

    /**
     * Process direct referral commission (only on first package purchase)
     */
    public function processDirectReferralCommission($newUserId)
    {
        $newUser = User::with('package')->find($newUserId);
        
        if (!$newUser || !$newUser->sponsor_id || !$newUser->package) {
            return false;
        }

        $sponsor = User::find($newUser->sponsor_id);
        
        if (!$sponsor) {
            return false;
        }

        $bonusAmount = $newUser->package->direct_referral_bonus;

        if ($bonusAmount <= 0) {
            return false;
        }

        DB::transaction(function () use ($sponsor, $newUser, $bonusAmount) {
            // Create commission record
            Commission::create([
                'user_id' => $sponsor->id,
                'from_user_id' => $newUser->id,
                'type' => 'direct_referral',
                'amount' => $bonusAmount,
                'description' => 'Direct referral bonus from ' . $newUser->username,
                'status' => 'approved'
            ]);

            // Update sponsor's commission balance
            $balanceBefore = $sponsor->commission_balance;
            $sponsor->increment('commission_balance', $bonusAmount);
            
            // Create transaction record
            Transaction::create([
                'user_id' => $sponsor->id,
                'type' => 'commission',
                'amount' => $bonusAmount,
                'transaction_type' => 'commission',
                'description' => 'Direct referral bonus from ' . $newUser->username,
                'reference' => 'DR-' . $newUser->id,
                'status' => 'completed',
            ]);

            // Create notification
            $this->notificationService->notifyCommissionEarned(
                $sponsor->id,
                $bonusAmount,
                $newUser->username
            );

            // Notify sponsor about new referral
            $this->notificationService->notifyNewReferral(
                $sponsor->id,
                $newUser->username
            );
        });

        return true;
    }

    /**
     * Get total earnings
     */
    public function getTotalEarnings($userId)
    {
        return Commission::where('user_id', $userId)
            ->where('status', 'approved')
            ->sum('amount');
    }

    /**
     * Get earnings by type
     */
    public function getEarningsByType($userId)
    {
        return Commission::where('user_id', $userId)
            ->where('status', 'approved')
            ->groupBy('type')
            ->selectRaw('type, SUM(amount) as total')
            ->get();
    }

    /**
     * Release all pending commissions when user activates package
     */
    public function releasePendingCommissions($userId)
    {
        $user = User::with('package')->find($userId);

        if (!$user || !$user->package_id || !$user->package) {
            return false;
        }

        // Get all pending commissions
        $pendingCommissions = Commission::where('user_id', $userId)
            ->where('status', 'pending')
            ->get();

        if ($pendingCommissions->isEmpty()) {
            return true;
        }

        $totalReleased = 0;

        DB::transaction(function () use ($user, $pendingCommissions, &$totalReleased) {
            foreach ($pendingCommissions as $commission) {
                // Update commission status to approved
                $commission->update([
                    'status' => 'approved',
                    'description' => str_replace(' (Locked - Activate package to unlock)', '', $commission->description) . ' (Released)'
                ]);

                $totalReleased += $commission->amount;
            }

            // Credit all pending commissions to wallet
            if ($totalReleased > 0) {
                $balanceBefore = $user->commission_balance;
                $user->increment('commission_balance', $totalReleased);

                // Create transaction record
                Transaction::create([
                    'user_id' => $user->id,
                    'type' => 'credit',
                    'amount' => $totalReleased,
                    'transaction_type' => 'pending_commission_release',
                    'description' => 'Released ' . $pendingCommissions->count() . ' pending commission(s)',
                    'reference' => 'PCR-' . time(),
                    'balance_before' => $balanceBefore,
                    'balance_after' => $balanceBefore + $totalReleased
                ]);

                // Notify user about released commissions
                $this->notificationService->notifyCommissionReleased(
                    $user->id,
                    $totalReleased,
                    $pendingCommissions->count()
                );
            }
        });

        return true;
    }

    /**
     * Get total locked (pending) commissions
     */
    public function getLockedCommissions($userId)
    {
        return Commission::where('user_id', $userId)
            ->where('status', 'pending')
            ->sum('amount');
    }

    /**
     * Get count of pending commissions
     */
    public function getPendingCommissionCount($userId)
    {
        return Commission::where('user_id', $userId)
            ->where('status', 'pending')
            ->count();
    }

    /**
     * Process multi-level commissions
     * Distributes commission to all upline users up to 5 levels
     * Each level gets a configured percentage of the base amount
     */
    public function processMultiLevelCommission($depositAmount, $sponsorUsername, $newUserId = null)
    {
        $sponsor = User::where('username', $sponsorUsername)->first();

        if (!$sponsor) {
            return false;
        }

        // Get configured percentages from settings
        $settings = app('App\Models\Setting');
        $levelPercentages = [];
        $levelStatuses = [];

        for ($level = 1; $level <= 5; $level++) {
            $levelPercentages[$level] = $settings::getValue('commission_level_' . $level . '_percentage', $this->getDefaultPercentage($level));
            $levelStatuses[$level] = $settings::getValue('commission_level_' . $level . '_enabled', true);
        }

        // Traverse upline and distribute commissions
        $currentUser = $sponsor;
        $level = 1;
        $commissionRecords = [];
        $sponsorId = $sponsor->id;

        DB::transaction(function () use (
            &$currentUser, 
            &$level, 
            $depositAmount, 
            $levelPercentages, 
            $levelStatuses, 
            $newUserId,
            &$commissionRecords,
            $sponsorId
        ) {
            while ($currentUser && $level <= 5) {
                // Check if level is enabled
                if (!$levelStatuses[$level]) {
                    $level++;
                    
                    // Move to parent
                    if ($currentUser->parent_id) {
                        $currentUser = User::find($currentUser->parent_id);
                    } else {
                        break;
                    }
                    continue;
                }

                // Calculate commission for this level
                $percentage = $levelPercentages[$level] / 100;
                $commissionAmount = $depositAmount * $percentage;

                if ($commissionAmount > 0) {
                    // Check if user has active package
                    $hasActivePackage = $currentUser->package_id !== null && 
                                       $currentUser->package !== null;
                    
                    $commissionStatus = $hasActivePackage ? 'approved' : 'pending';

                    // Create commission record
                    $commission = Commission::create([
                        'user_id' => $currentUser->id,
                        'from_user_id' => $newUserId,
                        'type' => 'multi_level',
                        'amount' => $commissionAmount,
                        'level' => $level,
                        'sponsor_id' => $sponsorId,
                        'description' => 'Level ' . $level . ' commission (' . $levelPercentages[$level] . '%) from network',
                        'status' => $commissionStatus
                    ]);

                    $commissionRecords[] = [
                        'user' => $currentUser,
                        'amount' => $commissionAmount,
                        'commission' => $commission,
                        'status' => $commissionStatus
                    ];

                    // If user has active package, credit their wallet
                    if ($hasActivePackage) {
                        $balanceBefore = $currentUser->commission_balance;
                        $currentUser->increment('commission_balance', $commissionAmount);

                        // Create transaction record
                        Transaction::create([
                            'user_id' => $currentUser->id,
                            'type' => 'credit',
                            'amount' => $commissionAmount,
                            'transaction_type' => 'multi_level_commission',
                            'description' => 'Level ' . $level . ' commission from network',
                            'reference' => 'ML-' . $commission->id,
                            'balance_before' => $balanceBefore,
                            'balance_after' => $balanceBefore + $commissionAmount
                        ]);

                        // Send notification for approved commission
                        $this->notificationService->notifyCommissionEarned(
                            $currentUser->id,
                            $commissionAmount,
                            'Level ' . $level . ' commission'
                        );
                    } else {
                        // Notify about locked commission
                        $this->notificationService->notifyLockedCommission(
                            $currentUser->id,
                            $commissionAmount,
                            'Activate your package to unlock Level ' . $level . ' commission'
                        );
                    }
                }

                // Move to parent
                if ($currentUser->parent_id) {
                    $currentUser = User::find($currentUser->parent_id);
                    $level++;
                } else {
                    break;
                }
            }
        });

        return count($commissionRecords) > 0;
    }

    /**
     * Get default percentage for a level
     */
    private function getDefaultPercentage($level)
    {
        $defaults = [
            1 => 10,  // Level 1: 10%
            2 => 5,   // Level 2: 5%
            3 => 3,   // Level 3: 3%
            4 => 2,   // Level 4: 2%
            5 => 1    // Level 5: 1%
        ];

        return $defaults[$level] ?? 0;
    }

    /**
     * Get earnings by level
     */
    public function getEarningsByLevel($userId)
    {
        return Commission::where('user_id', $userId)
            ->where('status', 'approved')
            ->where('type', 'multi_level')
            ->groupBy('level')
            ->selectRaw('level, SUM(amount) as total, COUNT(*) as count')
            ->orderBy('level')
            ->get();
    }
}
