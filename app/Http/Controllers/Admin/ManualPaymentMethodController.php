<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ManualPaymentMethod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ManualPaymentMethodController extends Controller
{
    /**
     * Display a listing of manual payment methods
     */
    public function index()
    {
        $methods = ManualPaymentMethod::orderBy('display_order')->get();

        return view('admin.manual-payment-methods.index', compact('methods'));
    }

    /**
     * Show the form for creating a new manual payment method
     */
    public function create()
    {
        $types = [
            'bank' => 'Bank Transfer',
            'crypto' => 'Cryptocurrency',
            'check' => 'Check/Cheque',
            'wire' => 'Wire Transfer',
            'momo' => 'Mobile Money',
            'other' => 'Other',
        ];

        return view('admin.manual-payment-methods.create', compact('types'));
    }

    /**
     * Store a newly created manual payment method in database
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:bank,crypto,check,wire,momo,other',
            'description' => 'nullable|string',
            'instructions' => 'nullable|string',
            'account_holder' => 'nullable|string|max:255',
            'account_number' => 'nullable|string|max:255',
            'bank_name' => 'nullable|string|max:255',
            'bank_code' => 'nullable|string|max:255',
            'ifsc_code' => 'nullable|string|max:255',
            'swift_code' => 'nullable|string|max:255',
            'routing_number' => 'nullable|string|max:255',
            'crypto_address' => 'nullable|string|max:255',
            'crypto_currency' => 'nullable|string|max:50',
            'momo_number' => 'nullable|string|max:20',
            'momo_provider' => 'nullable|string|max:100',
            'is_active' => 'nullable|boolean',
            'display_order' => 'nullable|integer|min:0',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
        ]);

        // Handle photo upload
        if ($request->hasFile('photo')) {
            $photo = $request->file('photo');
            $photoPath = $photo->store('payment-methods', 'public');
            $validated['photo'] = $photoPath;
        }

        ManualPaymentMethod::create($validated);

        return redirect()->route('admin.manual-payment-methods.index')
            ->with('success', 'Manual payment method created successfully!');
    }

    /**
     * Display the specified manual payment method
     */
    public function show(ManualPaymentMethod $manualPaymentMethod)
    {
        return view('admin.manual-payment-methods.show', compact('manualPaymentMethod'));
    }

    /**
     * Show the form for editing the specified manual payment method
     */
    public function edit(ManualPaymentMethod $manualPaymentMethod)
    {
        $types = [
            'bank' => 'Bank Transfer',
            'crypto' => 'Cryptocurrency',
            'check' => 'Check/Cheque',
            'wire' => 'Wire Transfer',
            'momo' => 'Mobile Money',
            'other' => 'Other',
        ];

        return view('admin.manual-payment-methods.edit', compact('manualPaymentMethod', 'types'));
    }

    /**
     * Update the specified manual payment method in database
     */
    public function update(Request $request, ManualPaymentMethod $manualPaymentMethod)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:bank,crypto,check,wire,momo,other',
            'description' => 'nullable|string',
            'instructions' => 'nullable|string',
            'account_holder' => 'nullable|string|max:255',
            'account_number' => 'nullable|string|max:255',
            'bank_name' => 'nullable|string|max:255',
            'bank_code' => 'nullable|string|max:255',
            'ifsc_code' => 'nullable|string|max:255',
            'swift_code' => 'nullable|string|max:255',
            'routing_number' => 'nullable|string|max:255',
            'crypto_address' => 'nullable|string|max:255',
            'crypto_currency' => 'nullable|string|max:50',
            'momo_number' => 'nullable|string|max:20',
            'momo_provider' => 'nullable|string|max:100',
            'is_active' => 'nullable|boolean',
            'display_order' => 'nullable|integer|min:0',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
        ]);

        // Handle photo upload
        if ($request->hasFile('photo')) {
            // Delete old photo if exists
            if ($manualPaymentMethod->photo && Storage::disk('public')->exists($manualPaymentMethod->photo)) {
                Storage::disk('public')->delete($manualPaymentMethod->photo);
            }
            
            $photo = $request->file('photo');
            $photoPath = $photo->store('payment-methods', 'public');
            $validated['photo'] = $photoPath;
        }

        $manualPaymentMethod->update($validated);

        return redirect()->route('admin.manual-payment-methods.index')
            ->with('success', 'Manual payment method updated successfully!');
    }

    /**
     * Remove the specified manual payment method from database
     */
    public function destroy(ManualPaymentMethod $manualPaymentMethod)
    {
        // Delete photo if exists
        if ($manualPaymentMethod->photo && Storage::disk('public')->exists($manualPaymentMethod->photo)) {
            Storage::disk('public')->delete($manualPaymentMethod->photo);
        }

        $manualPaymentMethod->delete();

        return redirect()->route('admin.manual-payment-methods.index')
            ->with('success', 'Manual payment method deleted successfully!');
    }

    /**
     * Toggle the status of a manual payment method
     */
    public function toggleStatus(ManualPaymentMethod $manualPaymentMethod)
    {
        $manualPaymentMethod->update([
            'is_active' => !$manualPaymentMethod->is_active,
        ]);

        return redirect()->route('admin.manual-payment-methods.index')
            ->with('success', 'Payment method status updated!');
    }
}
