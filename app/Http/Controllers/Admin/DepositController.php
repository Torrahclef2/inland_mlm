<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DepositController extends Controller
{
    /**
     * Display deposit requests (pending deposits)
     */
    public function requests(Request $request)
    {
        $query = Transaction::with('user')
            ->where('transaction_type', 'deposit')
            ->latest('created_at');

        // Search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Status filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $deposits = $query->paginate(25);

        // Calculate statistics
        $pendingCount = Transaction::where('transaction_type', 'deposit')
            ->where('status', 'pending')
            ->count();
        
        $pendingAmount = Transaction::where('transaction_type', 'deposit')
            ->where('status', 'pending')
            ->sum('amount');
        
        $approvedTodayCount = Transaction::where('transaction_type', 'deposit')
            ->where('status', 'completed')
            ->whereDate('created_at', today())
            ->count();
        
        $approvedTodayAmount = Transaction::where('transaction_type', 'deposit')
            ->where('status', 'completed')
            ->whereDate('created_at', today())
            ->sum('amount');

        return view('admin.deposits.requests', compact(
            'deposits',
            'pendingCount',
            'pendingAmount',
            'approvedTodayCount',
            'approvedTodayAmount'
        ));
    }

    /**
     * Display all deposits (deposit history)
     */
    public function list(Request $request)
    {
        $query = Transaction::with('user')
            ->where('transaction_type', 'deposit')
            ->latest('created_at');

        // Search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Status filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Method filter
        if ($request->filled('method')) {
            $query->where('payment_method', $request->method);
        }

        $deposits = $query->paginate(25);

        // Calculate statistics
        $totalDeposits = Transaction::where('transaction_type', 'deposit')->count();
        $totalAmount = Transaction::where('transaction_type', 'deposit')->sum('amount');
        $completedCount = Transaction::where('transaction_type', 'deposit')
            ->where('status', 'completed')
            ->count();
        $pendingCount = Transaction::where('transaction_type', 'deposit')
            ->where('status', 'pending')
            ->count();

        return view('admin.deposits.list', compact(
            'deposits',
            'totalDeposits',
            'totalAmount',
            'completedCount',
            'pendingCount'
        ));
    }

    /**
     * Display deposit methods management
     */
    public function methods()
    {
        $methods = [
            'bank_transfer' => Setting::get('deposit_method_bank_transfer')->value ?? true,
            'credit_card' => Setting::get('deposit_method_credit_card')->value ?? true,
            'wallet' => Setting::get('deposit_method_wallet')->value ?? true,
            'crypto' => Setting::get('deposit_method_crypto')->value ?? true,
        ];

        $config = [
            'min_deposit' => Setting::get('deposit_min_amount')->value ?? 10,
            'max_deposit' => Setting::get('deposit_max_amount')->value ?? 50000,
            'auto_approve' => Setting::get('deposit_auto_approve')->value ?? false,
            'processing_fee' => Setting::get('deposit_processing_fee')->value ?? 0,
        ];

        $stats = [
            'bank_transfer' => Transaction::where('transaction_type', 'deposit')
                ->where('payment_method', 'bank_transfer')
                ->count(),
            'credit_card' => Transaction::where('transaction_type', 'deposit')
                ->where('payment_method', 'credit_card')
                ->count(),
            'wallet' => Transaction::where('transaction_type', 'deposit')
                ->where('payment_method', 'wallet')
                ->count(),
            'crypto' => Transaction::where('transaction_type', 'deposit')
                ->where('payment_method', 'crypto')
                ->count(),
        ];

        return view('admin.deposits.methods', compact('methods', 'config', 'stats'));
    }

    /**
     * Show deposit details
     */
    public function show($transaction)
    {
        $deposit = Transaction::with('user')->findOrFail($transaction);
        
        return view('admin.deposits.show', compact('deposit'));
    }

    /**
     * Approve a pending deposit (manual payment method)
     */
    public function approve(Request $request, $transactionId)
    {
        $transaction = Transaction::findOrFail($transactionId);

        // Can only approve pending deposits
        if ($transaction->status !== 'pending') {
            return back()->with('error', 'Only pending deposits can be approved.');
        }

        DB::beginTransaction();
        try {
            // Update transaction status
            $transaction->status = 'completed';
            $transaction->save();

            // Add funds to user's wallet
            $user = $transaction->user;
            $user->wallet_balance += $transaction->amount;
            $user->save();

            // Send notification to user
            $notificationService = app('App\Services\NotificationService');
            $notificationService->notifyDeposit($user->id, $transaction->amount, 'completed');

            // Notify admins about deposit approval
            \App\Services\AdminNotificationService::notifyDepositApproved(
                $transaction->id,
                $user->name,
                $transaction->amount
            );

            DB::commit();

            return back()->with('success', 'Deposit approved successfully! Funds added to user wallet.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to approve deposit: ' . $e->getMessage());
        }
    }

    /**
     * Reject a pending deposit (manual payment method)
     */
    public function reject(Request $request, $transactionId)
    {
        $request->validate([
            'reason' => 'required|string|min:5|max:500',
        ]);

        $transaction = Transaction::findOrFail($transactionId);

        // Can only reject pending deposits
        if ($transaction->status !== 'pending') {
            return back()->with('error', 'Only pending deposits can be rejected.');
        }

        DB::beginTransaction();
        try {
            // Update transaction status
            $transaction->status = 'failed';
            $transaction->description = $transaction->description . ' (Rejected: ' . $request->reason . ')';
            $transaction->save();

            // Send notification to user
            $notificationService = app('App\Services\NotificationService');
            $notificationService->notifyDeposit($transaction->user_id, $transaction->amount, 'failed');

            DB::commit();

            return back()->with('success', 'Deposit rejected successfully. User has been notified.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to reject deposit: ' . $e->getMessage());
        }
    }

    /**
     * Update deposit method status
     */
    public function updateMethod(Request $request, $method)
    {
        $key = "deposit_method_{$method}";
        Setting::set($key, $request->filled('enabled') ? 'true' : 'false', 'boolean');
        
        return back()->with('success', ucfirst(str_replace('_', ' ', $method)) . ' method updated successfully!');
    }

    /**
     * Configure deposit methods settings
     */
    public function configureMethods(Request $request)
    {
        $request->validate([
            'min_deposit' => 'required|integer|min:1',
            'max_deposit' => 'required|integer|min:1',
            'auto_approve' => 'nullable|boolean',
            'processing_fee' => 'nullable|numeric|min:0|max:100',
        ]);

        Setting::set('deposit_min_amount', $request->min_deposit, 'integer');
        Setting::set('deposit_max_amount', $request->max_deposit, 'integer');
        Setting::set('deposit_auto_approve', $request->filled('auto_approve') ? 'true' : 'false', 'boolean');
        Setting::set('deposit_processing_fee', $request->processing_fee ?? 0, 'string');

        return back()->with('success', 'Deposit configuration updated successfully!');
    }
}
