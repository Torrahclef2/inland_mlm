<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::with('package')->paginate(15);
        return view('admin.users.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $packages = \App\Models\Package::all();
        return view('admin.users.create', compact('packages'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'username' => 'required|string|unique:users,username|max:50',
            'phone' => 'nullable|string|max:20',
            'package_id' => 'nullable|exists:packages,id',
            'is_active' => 'boolean',
            // Address
            'address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'country' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date',
            // Bank Details
            'bank_name' => 'nullable|string|max:255',
            'bank_account_name' => 'nullable|string|max:255',
            'bank_account_number' => 'nullable|string|max:100',
            'bank_swift_code' => 'nullable|string|max:50',
            'bank_iban' => 'nullable|string|max:100',
            // Crypto Details
            'crypto_type' => 'nullable|string|max:50',
            'crypto_wallet_address' => 'nullable|string|max:255',
            'crypto_network' => 'nullable|string|max:100',
        ]);

        // Hash the password
        $validated['password'] = bcrypt($validated['password']);

        $user = User::create($validated);

        return redirect()->route('admin.users.show', $user->id)
                       ->with('success', 'User created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $user = User::with(['package', 'sponsor'])->findOrFail($id);
        return view('admin.users.show', compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $user = User::with(['package', 'sponsor'])->findOrFail($id);
        $packages = \App\Models\Package::all();
        return view('admin.users.edit', compact('user', 'packages'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'package_id' => 'nullable|exists:packages,id',
            'is_active' => 'boolean',
            // Address
            'address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'country' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date',
            // Bank Details
            'bank_name' => 'nullable|string|max:255',
            'bank_account_name' => 'nullable|string|max:255',
            'bank_account_number' => 'nullable|string|max:100',
            'bank_swift_code' => 'nullable|string|max:50',
            'bank_iban' => 'nullable|string|max:100',
            // Crypto Details
            'crypto_type' => 'nullable|string|max:50',
            'crypto_wallet_address' => 'nullable|string|max:255',
            'crypto_network' => 'nullable|string|max:100',
            // KYC
            'kyc_status' => 'nullable|in:pending,verified,rejected',
        ]);

        $user->update($validated);

        return redirect()->route('admin.users.show', $user->id)
                       ->with('success', 'User updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
