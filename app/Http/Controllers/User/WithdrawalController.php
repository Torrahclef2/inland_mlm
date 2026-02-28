<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Withdrawal;
use App\Models\Setting;
use Illuminate\Http\Request;

class WithdrawalController extends Controller
{
    public function index()
    {
        $user = auth('web')->user();
        
        $withdrawals = $user->withdrawals()
            ->latest()
            ->paginate(15);
        
        $stats = [
            'total_withdrawn' => $user->withdrawals()->where('status', 'approved')->sum('amount'),
            'pending_amount' => $user->withdrawals()->where('status', 'pending')->sum('amount'),
            'available_balance' => $user->commission_balance,
        ];

        return view('user.withdrawals.index', compact('withdrawals', 'stats'));
    }

    public function create()
    {
        $user = auth('web')->user();
        return view('user.withdrawals.create', compact('user'));
    }

    public function store(Request $request)
    {
        $user = auth('web')->user();
        
        // Get withdrawal rules
        $minAmount = Setting::get('withdrawal_minimum', 50);
        $maxAmount = Setting::get('withdrawal_maximum', 10000);
        $maxPerDay = Setting::get('withdrawal_max_per_day', 3);
        $maxPerMonth = Setting::get('withdrawal_max_per_month', 20);
        $dailyLimit = Setting::get('withdrawal_daily_limit', 50000);
        $requireKyc = Setting::get('withdrawal_require_kyc', true);
        $minCommission = Setting::get('withdrawal_minimum_commission', 100);
        $holdPeriodDays = Setting::get('withdrawal_hold_period_days', 7);
        $feePercentage = Setting::get('withdrawal_fee_percentage', 2);
        $feeFixed = Setting::get('withdrawal_fee_fixed', 0);
        
        // Check if KYC enforcement is enabled
        if ($requireKyc && $user->kyc_status !== 'verified') {
            return back()->with('error', 'Please complete KYC verification before making withdrawals. Visit your profile to submit KYC documents.');
        }
        
        // Check minimum commission earned
        if ($user->commission_balance < $minCommission) {
            return back()->with('error', "You must have at least " . currency($minCommission) . " in commission balance before withdrawing. Current balance: " . currency($user->commission_balance));
        }
        
        // Check hold period
        if ($holdPeriodDays > 0 && $user->created_at->addDays($holdPeriodDays)->isFuture()) {
            $daysRemaining = now()->diffInDays($user->created_at->addDays($holdPeriodDays));
            return back()->with('error', "Your account must be active for {$holdPeriodDays} days before withdrawing. Please wait {$daysRemaining} more days.");
        }
        
        // Check daily withdrawal count
        $todayCount = $user->withdrawals()
            ->whereDate('created_at', today())
            ->count();
        
        if ($todayCount >= $maxPerDay) {
            return back()->with('error', "You have reached the maximum of {$maxPerDay} withdrawals per day. Please try again tomorrow.");
        }
        
        // Check monthly withdrawal count
        $monthCount = $user->withdrawals()
            ->whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->count();
        
        if ($monthCount >= $maxPerMonth) {
            return back()->with('error', "You have reached the maximum of {$maxPerMonth} withdrawals per month.");
        }
        
        // Validate withdrawal amount
        $request->validate([
            'amount' => "required|numeric|min:{$minAmount}|max:{$maxAmount}",
            'payment_method' => 'required|string',
            'payment_details' => 'required|string',
        ], [
            'amount.min' => "Minimum withdrawal amount is " . currency($minAmount),
            'amount.max' => "Maximum withdrawal amount is " . currency($maxAmount),
        ]);
        
        // Check available balance (wallet + commission)
        $totalAvailable = $user->wallet_balance + $user->commission_balance;
        if ($request->amount > $totalAvailable) {
            return back()->with('error', "Insufficient balance. Available: " . currency($totalAvailable));
        }
        
        // Check daily platform limit
        $dailyWithdrawn = Withdrawal::whereDate('created_at', today())
            ->where('status', '!=', 'rejected')
            ->sum('amount');
        
        if (($dailyWithdrawn + $request->amount) > $dailyLimit) {
            $remaining = $dailyLimit - $dailyWithdrawn;
            return back()->with('error', "Daily platform limit reached. Only " . currency($remaining) . " available for withdrawal today.");
        }
        
        // Calculate fees
        $totalFee = ($request->amount * ($feePercentage / 100)) + $feeFixed;
        $netAmount = $request->amount - $totalFee;
        
        // Create withdrawal record
        $withdrawal = Withdrawal::create([
            'user_id' => $user->id,
            'amount' => $request->amount,
            'payment_method' => $request->payment_method,
            'payment_details' => $request->payment_details,
            'status' => 'pending',
            'fee_amount' => $totalFee,
            'net_amount' => $netAmount,
        ]);
        
        // Notify admins about new withdrawal request
        \App\Services\AdminNotificationService::notifyWithdrawal(
            $withdrawal->id,
            $user->name,
            $request->amount,
            $request->payment_method
        );
        
        // Deduct from balance (prefer commission balance first)
        if ($user->commission_balance >= $request->amount) {
            $user->decrement('commission_balance', $request->amount);
        } else {
            $fromCommission = $user->commission_balance;
            $fromWallet = $request->amount - $fromCommission;
            $user->commission_balance = 0;
            $user->wallet_balance -= $fromWallet;
            $user->save();
        }

        return redirect()->route('user.withdrawals.index')
            ->with('success', "Withdrawal request submitted! Amount: " . currency($request->amount) . ", Fee: " . currency($totalFee) . ", You will receive: " . currency($netAmount));
    }

    public function show(Withdrawal $withdrawal)
    {
        $this->authorize('view', $withdrawal);
        return view('user.withdrawals.show', compact('withdrawal'));
    }
}
