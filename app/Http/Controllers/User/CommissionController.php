<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Services\CommissionService;
use Illuminate\Http\Request;

class CommissionController extends Controller
{
    protected $commissionService;

    public function __construct(CommissionService $commissionService)
    {
        $this->commissionService = $commissionService;
    }

    public function index()
    {
        $user = auth('web')->user();
        
        $commissions = $user->commissions()
            ->with(['fromUser'])
            ->latest()
            ->paginate(20);
        
        $stats = [
            'total_earnings' => $this->commissionService->getTotalEarnings($user->id),
            'earnings_by_type' => $this->commissionService->getEarningsByType($user->id),
            'earnings_by_level' => $this->commissionService->getEarningsByLevel($user->id),
            'this_month_earnings' => $user->commissions()
                ->whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->sum('amount'),
            'locked_commissions' => $this->commissionService->getLockedCommissions($user->id),
            'pending_commission_count' => $this->commissionService->getPendingCommissionCount($user->id),
        ];

        return view('user.commissions', compact('commissions', 'stats'));
    }
}
