<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class WithdrawalRulesController extends Controller
{
    /**
     * Display withdrawal rules settings
     */
    public function index()
    {
        $rules = [
            'minimum_withdrawal' => Setting::get('withdrawal_minimum', 50),
            'maximum_withdrawal' => Setting::get('withdrawal_maximum', 10000),
            'max_withdrawals_per_day' => Setting::get('withdrawal_max_per_day', 3),
            'max_withdrawals_per_month' => Setting::get('withdrawal_max_per_month', 20),
            'daily_limit' => Setting::get('withdrawal_daily_limit', 50000),
            'processing_days' => Setting::get('withdrawal_processing_days', 3),
            'require_kyc' => Setting::get('withdrawal_require_kyc', true),
            'minimum_commission' => Setting::get('withdrawal_minimum_commission', 100),
            'hold_period_days' => Setting::get('withdrawal_hold_period_days', 7),
            'fee_percentage' => Setting::get('withdrawal_fee_percentage', 2),
            'fee_fixed' => Setting::get('withdrawal_fee_fixed', 0),
        ];

        return view('admin.withdrawal-rules.index', compact('rules'));
    }

    /**
     * Update withdrawal rules
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'minimum_withdrawal' => 'required|numeric|min:1',
            'maximum_withdrawal' => 'required|numeric|min:1',
            'max_withdrawals_per_day' => 'required|integer|min:1',
            'max_withdrawals_per_month' => 'required|integer|min:1',
            'daily_limit' => 'required|numeric|min:1',
            'processing_days' => 'required|integer|min:1',
            'require_kyc' => 'boolean',
            'minimum_commission' => 'required|numeric|min:0',
            'hold_period_days' => 'required|integer|min:0',
            'fee_percentage' => 'required|numeric|min:0|max:100',
            'fee_fixed' => 'required|numeric|min:0',
        ]);

        // Save all settings
        Setting::set('withdrawal_minimum', $validated['minimum_withdrawal']);
        Setting::set('withdrawal_maximum', $validated['maximum_withdrawal']);
        Setting::set('withdrawal_max_per_day', $validated['max_withdrawals_per_day']);
        Setting::set('withdrawal_max_per_month', $validated['max_withdrawals_per_month']);
        Setting::set('withdrawal_daily_limit', $validated['daily_limit']);
        Setting::set('withdrawal_processing_days', $validated['processing_days']);
        Setting::set('withdrawal_require_kyc', $request->has('require_kyc'));
        Setting::set('withdrawal_minimum_commission', $validated['minimum_commission']);
        Setting::set('withdrawal_hold_period_days', $validated['hold_period_days']);
        Setting::set('withdrawal_fee_percentage', $validated['fee_percentage']);
        Setting::set('withdrawal_fee_fixed', $validated['fee_fixed']);

        return redirect()->route('admin.withdrawal-rules.index')
                       ->with('success', 'Withdrawal rules updated successfully!');
    }
}
