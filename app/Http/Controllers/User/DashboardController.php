<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Services\BinaryTreeService;
use App\Services\CommissionService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    protected $binaryTreeService;
    protected $commissionService;

    public function __construct(BinaryTreeService $binaryTreeService, CommissionService $commissionService)
    {
        $this->binaryTreeService = $binaryTreeService;
        $this->commissionService = $commissionService;
    }

    public function index()
    {
        $user = auth('web')->user();
        
        // Get current month earnings
        $currentMonthEarnings = $user->commissions()
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('amount');
            
        // Get last month earnings for comparison
        $lastMonthEarnings = $user->commissions()
            ->whereMonth('created_at', now()->subMonth()->month)
            ->whereYear('created_at', now()->subMonth()->year)
            ->sum('amount');
            
        // Calculate percentage change
        $earningsChange = $lastMonthEarnings > 0 
            ? (($currentMonthEarnings - $lastMonthEarnings) / $lastMonthEarnings) * 100 
            : ($currentMonthEarnings > 0 ? 100 : 0);
            
        // Get this week's new referrals
        $weeklyReferrals = $user->referrals()
            ->where('created_at', '>=', now()->startOfWeek())
            ->count();
            
        // Get this month's new members in network
        $monthlyNewMembers = \App\Models\User::where(function($query) use ($user) {
                $query->where('sponsor_id', $user->username)
                    ->orWhere('parent_id', $user->id);
            })
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        $stats = [
            'wallet_balance' => $user->wallet_balance,
            'commission_balance' => $user->commission_balance,
            'total_earnings' => $this->commissionService->getTotalEarnings($user->id),
            'direct_referrals' => $user->referrals()->count(),
            'team_size' => $this->binaryTreeService->getTeamSize($user->id),
            'left_count' => $user->left_count,
            'right_count' => $user->right_count,
            'earnings_change' => round($earningsChange, 1),
            'weekly_referrals' => $weeklyReferrals,
            'monthly_new_members' => $monthlyNewMembers,
            'current_month_earnings' => $currentMonthEarnings,
            'locked_commissions' => $this->commissionService->getLockedCommissions($user->id),
            'pending_commission_count' => $this->commissionService->getPendingCommissionCount($user->id),
        ];

        $recent_commissions = $user->commissions()->latest()->limit(5)->get();
        $earnings_by_type = $this->commissionService->getEarningsByType($user->id);

        return view('user.dashboard', compact('stats', 'recent_commissions', 'earnings_by_type'));
    }
}
