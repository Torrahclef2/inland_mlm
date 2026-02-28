<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Package;
use App\Services\BinaryTreeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class RegisterController extends Controller
{
    protected $binaryTreeService;

    public function __construct(BinaryTreeService $binaryTreeService)
    {
        $this->binaryTreeService = $binaryTreeService;
    }

    /**
     * Show registration form
     */
    public function showRegistrationForm(Request $request)
    {
        $sponsor = null;
        $sponsorUsername = $request->query('ref');

        if ($sponsorUsername) {
            $sponsor = User::where('username', $sponsorUsername)->first();
        }

        $packages = Package::where('is_active', true)->orderBy('price')->get();

        return view('user.register', compact('sponsor', 'packages'));
    }

    /**
     * Handle registration
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'username' => 'required|string|unique:users,username|alpha_dash|min:4|max:20',
            'phone' => 'nullable|string|max:20',
            'password' => 'required|string|min:8|confirmed',
            'sponsor_id' => 'nullable|exists:users,username',
            'position' => 'nullable|in:left,right',
        ]);

        // Create user
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'username' => $validated['username'],
            'phone' => $validated['phone'] ?? null,
            'password' => Hash::make($validated['password']),
            'sponsor_id' => $validated['sponsor_id'] ?? null,
            'position' => $validated['position'] ?? null,
            'wallet_balance' => 0,
            'commission_balance' => 0,
            'is_active' => true,
        ]);

        // Place user in binary tree if sponsor exists
        if ($validated['sponsor_id']) {
            $position = $validated['position'] ?? 'left';
            $this->binaryTreeService->placeUser($validated['sponsor_id'], $user->id, $position);
        }

        // Log the user in
        Auth::guard('web')->login($user);

        return redirect()->route('user.packages.index')
            ->with('success', 'Registration successful! Please select a package to get started.');
    }
}
