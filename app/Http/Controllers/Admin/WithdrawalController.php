<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Withdrawal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WithdrawalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $status = request('status');
        $query = Withdrawal::with('user');
        
        if ($status) {
            $query->where('status', $status);
        }
        
        $withdrawals = $query->latest()->paginate(15);
        return view('admin.withdrawals.index', compact('withdrawals'));
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $withdrawal = Withdrawal::with('user')->findOrFail($id);
        return view('admin.withdrawals.show', compact('withdrawal'));
    }

    /**
     * Approve a withdrawal request
     */
    public function approve(Request $request, $id)
    {
        $withdrawal = Withdrawal::with('user')->findOrFail($id);

        if ($withdrawal->status !== 'pending') {
            return back()->with('error', 'Only pending withdrawals can be approved.');
        }

        DB::beginTransaction();
        try {
            // Update withdrawal status
            $withdrawal->update([
                'status' => 'approved',
                'approved_at' => now(),
                'approved_by' => auth('admin')->id(),
            ]);

            // Notify admins about approval
            \App\Services\AdminNotificationService::notifyWithdrawalApproved(
                $withdrawal->id,
                $withdrawal->user->name,
                $withdrawal->amount
            );

            DB::commit();
            return back()->with('success', 'Withdrawal approved successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to approve withdrawal: ' . $e->getMessage());
        }
    }

    /**
     * Reject a withdrawal request
     */
    public function reject(Request $request, $id)
    {
        $withdrawal = Withdrawal::with('user')->findOrFail($id);

        if ($withdrawal->status !== 'pending') {
            return back()->with('error', 'Only pending withdrawals can be rejected.');
        }

        $validated = $request->validate([
            'rejection_reason' => 'nullable|string|max:255',
        ]);

        DB::beginTransaction();
        try {
            // Update withdrawal status
            $withdrawal->update([
                'status' => 'rejected',
                'rejection_reason' => $validated['rejection_reason'],
                'rejected_at' => now(),
                'rejected_by' => auth('admin')->id(),
            ]);

            // Refund the amount back to user
            $user = $withdrawal->user;
            $user->commission_balance += $withdrawal->amount;
            $user->save();

            // Notify admins about rejection
            \App\Services\AdminNotificationService::notifyWithdrawalRejected(
                $withdrawal->id,
                $user->name,
                $withdrawal->amount,
                $validated['rejection_reason'] ?? null
            );

            DB::commit();
            return back()->with('success', 'Withdrawal rejected and amount refunded to user.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to reject withdrawal: ' . $e->getMessage());
        }
    }
}
