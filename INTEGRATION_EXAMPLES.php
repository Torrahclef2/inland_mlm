<?php

/**
 * INTEGRATION EXAMPLES
 * How to integrate multi-level commissions into your existing codebase
 */

// ================================================================
// EXAMPLE 1: Integrate into Deposit Approval (Admin)
// ================================================================

// Location: app/Http/Controllers/Admin/DepositController.php
// Method: approve()

namespace App\Http\Controllers\Admin;

use App\Services\CommissionService;

class DepositController extends Controller
{
    protected $commissionService;

    public function __construct(CommissionService $commissionService)
    {
        $this->commissionService = $commissionService;
    }

    public function approve(Transaction $transaction)
    {
        // Existing approval logic...
        $transaction->update(['status' => 'approved']);

        // ✅ ADD THIS: Process multi-level commissions
        $user = $transaction->user;
        if ($user && $user->sponsor) {
            $this->commissionService->processMultiLevelCommission(
                depositAmount: $transaction->amount,
                sponsorUsername: $user->sponsor->username,
                newUserId: $user->id
            );
        }

        // Rest of method...
    }
}

// ================================================================
// EXAMPLE 2: Integrate into Package Purchase (User)
// ================================================================

// Location: app/Http/Controllers/User/PackageController.php
// Method: subscribe()

namespace App\Http\Controllers\User;

use App\Services\CommissionService;

class PackageController extends Controller
{
    protected $commissionService;

    public function __construct(CommissionService $commissionService)
    {
        $this->commissionService = $commissionService;
    }

    public function subscribe(Package $package, Request $request)
    {
        $user = auth('web')->user();

        // Process payment and create subscription...
        $subscription = PackageSubscription::create([
            'user_id' => $user->id,
            'package_id' => $package->id,
            'purchased_at' => now(),
            'status' => 'active',
        ]);

        // ✅ ADD THIS: Process multi-level commissions on package purchase
        if ($user->sponsor) {
            $this->commissionService->processMultiLevelCommission(
                depositAmount: $package->price,
                sponsorUsername: $user->sponsor->username,
                newUserId: $user->id
            );
        }

        return redirect()->route('user.packages.index')
                       ->with('success', 'Package purchased successfully');
    }
}

// ================================================================
// EXAMPLE 3: Integrate into User Registration (Direct Referral)
// ================================================================

// Location: app/Http/Controllers/User/RegisterController.php
// Method: register()

namespace App\Http\Controllers\User;

use App\Services\CommissionService;

class RegisterController extends Controller
{
    protected $commissionService;

    public function __construct(CommissionService $commissionService)
    {
        $this->commissionService = $commissionService;
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users',
            'sponsor_username' => 'required|exists:users,username',
            // ... other validation
        ]);

        $sponsorUsername = $request->input('sponsor_username');
        
        // Create user...
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'username' => $this->generateUsername(),
            'sponsor_id' => User::where('username', $sponsorUsername)->first()->id,
            // ... other fields
        ]);

        // ✅ OPTIONAL: Process initial multi-level commissions
        // Only if you want to give commissions on registration (without package)
        // Otherwise, commissions trigger when user buys first package
        
        // $this->commissionService->processMultiLevelCommission(
        //     depositAmount: 0,  // Or some welcome bonus
        //     sponsorUsername: $sponsorUsername,
        //     newUserId: $user->id
        // );

        return redirect()->route('user.login');
    }
}

// ================================================================
// EXAMPLE 4: Manual Commission Payout in Admin
// ================================================================

// Location: app/Http/Controllers/Admin/CommissionController.php
// New method: manualPayout()

namespace App\Http\Controllers\Admin;

use App\Services\CommissionService;

class CommissionController extends Controller
{
    protected $commissionService;

    public function manualPayout(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'amount' => 'required|numeric|min:0.01',
        ]);

        $user = User::findOrFail($request->user_id);
        $sponsor = User::find($user->sponsor_id);

        if ($sponsor) {
            // ✅ Use commission service for manual payouts
            $this->commissionService->processMultiLevelCommission(
                depositAmount: $request->amount,
                sponsorUsername: $sponsor->username,
                newUserId: $user->id
            );

            return response()->json([
                'success' => true,
                'message' => 'Manual commission payout processed',
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'User has no sponsor',
        ], 400);
    }
}

// ================================================================
// EXAMPLE 5: Check User's Level Earnings (User Dashboard)
// ================================================================

// Location: app/Http/Controllers/User/DashboardController.php
// Method: index()

namespace App\Http\Controllers\User;

use App\Services\CommissionService;

class DashboardController extends Controller
{
    protected $commissionService;

    public function __construct(CommissionService $commissionService)
    {
        $this->commissionService = $commissionService;
    }

    public function index()
    {
        $user = auth('web')->user();

        $dashboardData = [
            'wallet_balance' => $user->wallet_balance,
            'commission_balance' => $user->commission_balance,
            'total_earnings' => $this->commissionService->getTotalEarnings($user->id),
            
            // ✅ NEW: Get earnings by level
            'earnings_by_level' => $this->commissionService->getEarningsByLevel($user->id),
            
            'referral_count' => $user->downlines()->count(),
            'active_referral_count' => $user->downlines()->whereHas('package')->count(),
        ];

        return view('user.dashboard', $dashboardData);
    }
}

// ================================================================
// EXAMPLE 6: Display Earnings Chart in User Dashboard View
// ================================================================

<!-- Location: resources/views/user/dashboard.blade.php -->

<div class="earnings-section">
    <h2>Your Multi-Level Earnings</h2>
    
    <div class="earnings-grid">
        @forelse($earnings_by_level as $level)
            <div class="level-card">
                <h3>Level {{ $level->level }}</h3>
                <p class="total">{{ $level->total }}</p>
                <p class="count">{{ $level->count }} commissions</p>
            </div>
        @empty
            <p>No multi-level earnings yet</p>
        @endforelse
    </div>

    <div class="chart">
        <canvas id="earningsChart"></canvas>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const earningsData = {!! json_encode($earnings_by_level->map(fn($e) => ['level' => $e->level, 'total' => $e->total])->values()) !!};
    
    const ctx = document.getElementById('earningsChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: earningsData.map(e => 'Level ' + e.level),
            datasets: [{
                label: 'Commission Earnings',
                data: earningsData.map(e => e.total),
                backgroundColor: 'rgba(99, 102, 241, 0.8)',
            }]
        }
    });
});
</script>

// ================================================================
// EXAMPLE 7: Query Commission Statistics
// ================================================================

namespace App\Models;

// Get total commissions by level across platform
$levelStats = Commission::where('type', 'multi_level')
    ->where('status', 'approved')
    ->groupBy('level')
    ->selectRaw('level, COUNT(*) as count, SUM(amount) as total')
    ->orderBy('level')
    ->get();

// Get top earners by level
$topEarners = Commission::where('type', 'multi_level')
    ->where('status', 'approved')
    ->with('user')
    ->groupBy('user_id', 'level')
    ->selectRaw('user_id, level, SUM(amount) as total')
    ->orderByDesc('total')
    ->limit(10)
    ->get();

// Get pending commissions that need attention
$pendingCommissions = Commission::where('type', 'multi_level')
    ->where('status', 'pending')
    ->with(['user', 'fromUser'])
    ->latest()
    ->get();

// ================================================================
// EXAMPLE 8: API Endpoint for Commission Info
// ================================================================

// Location: routes/api.php
Route::get('/user/{id}/commissions/by-level', function($id) {
    $user = User::findOrFail($id);
    $commissionService = app(CommissionService::class);
    
    return response()->json([
        'user_id' => $user->id,
        'username' => $user->username,
        'total_earnings' => $commissionService->getTotalEarnings($user->id),
        'earnings_by_level' => $commissionService->getEarningsByLevel($user->id),
    ]);
});

// ================================================================
// INTEGRATION CHECKLIST
// ================================================================

/*
Before going live with multi-level commissions, ensure:

☐ Commission service injected into relevant controllers
☐ processMultiLevelCommission() called after deposit approval
☐ processMultiLevelCommission() called after package purchase
☐ Settings configured with appropriate percentages
☐ Test with sample deposit to verify commissions distribute
☐ Verify locked commissions release on user activation
☐ Check notification system sends commission alerts
☐ User dashboard displays earnings by level
☐ Admin can view commission statistics
☐ Database queries optimized for commission lookups
☐ Error handling for missing sponsors
☐ Logging enabled for commission processing
☐ Tests written for multi-level scenarios
☐ Documentation updated for support team

*/
