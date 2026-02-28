<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    /**
     * Show profile page
     */
    public function index()
    {
        $user = auth('web')->user();
        return view('user.profile.index', compact('user'));
    }

    /**
     * Update profile information
     */
    public function updateProfile(Request $request)
    {
        $user = auth('web')->user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
        ]);

        $user->update($validated);

        return back()->with('success', 'Profile updated successfully!');
    }

    /**
     * Update password
     */
    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|string|min:8|confirmed',
        ]);

        $user = auth('web')->user();

        // Check if current password is correct
        if (!Hash::check($validated['current_password'], $user->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        // Update password
        $user->update([
            'password' => Hash::make($validated['new_password']),
        ]);

        return back()->with('success', 'Password updated successfully!');
    }

    /**
     * Upload profile avatar
     */
    public function uploadAvatar(Request $request)
    {
        $request->validate([
            'avatar' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $user = auth('web')->user();

        // Create uploads/avatar directory if it doesn't exist
        $uploadPath = public_path('uploads/avatar');
        if (!file_exists($uploadPath)) {
            mkdir($uploadPath, 0777, true);
        }

        // Delete old avatar if exists
        if ($user->avatar && file_exists(public_path($user->avatar))) {
            unlink(public_path($user->avatar));
        }

        // Generate unique filename
        $filename = time() . '_' . $user->id . '.' . $request->file('avatar')->extension();
        
        // Move file to public/uploads/avatar
        $request->file('avatar')->move($uploadPath, $filename);

        // Save relative path to database
        $user->update([
            'avatar' => 'uploads/avatar/' . $filename,
        ]);

        return back()->with('success', 'Profile picture updated successfully!');
    }

    /**
     * Update KYC information
     */
    public function updateKYC(Request $request)
    {
        $user = auth('web')->user();

        // Check if KYC is already verified
        if ($user->kyc_status === 'verified') {
            return back()->with('error', 'Your KYC is already verified.');
        }

        $validated = $request->validate([
            // Identity
            'id_type' => 'required|in:passport,national_id,drivers_license',
            'id_number' => 'required|string|max:50',
            'id_front_image' => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
            'id_back_image' => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
            'selfie_image' => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
            
            // Personal Details
            'date_of_birth' => 'required|date|before:today',
            'country' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'city' => 'required|string|max:100',
            'postal_code' => 'required|string|max:20',
            'address' => 'required|string|max:500',
        ]);

        // Create uploads/kyc directory if it doesn't exist
        $uploadPath = public_path('uploads/kyc');
        if (!file_exists($uploadPath)) {
            mkdir($uploadPath, 0777, true);
        }

        // Handle ID front image upload
        if ($request->hasFile('id_front_image')) {
            if ($user->id_front_image && file_exists(public_path($user->id_front_image))) {
                unlink(public_path($user->id_front_image));
            }
            $filename = 'id_front_' . $user->id . '_' . time() . '.' . $request->file('id_front_image')->extension();
            $request->file('id_front_image')->move($uploadPath, $filename);
            $validated['id_front_image'] = 'uploads/kyc/' . $filename;
        }

        // Handle ID back image upload
        if ($request->hasFile('id_back_image')) {
            if ($user->id_back_image && file_exists(public_path($user->id_back_image))) {
                unlink(public_path($user->id_back_image));
            }
            $filename = 'id_back_' . $user->id . '_' . time() . '.' . $request->file('id_back_image')->extension();
            $request->file('id_back_image')->move($uploadPath, $filename);
            $validated['id_back_image'] = 'uploads/kyc/' . $filename;
        }

        // Handle selfie image upload
        if ($request->hasFile('selfie_image')) {
            if ($user->selfie_image && file_exists(public_path($user->selfie_image))) {
                unlink(public_path($user->selfie_image));
            }
            $filename = 'selfie_' . $user->id . '_' . time() . '.' . $request->file('selfie_image')->extension();
            $request->file('selfie_image')->move($uploadPath, $filename);
            $validated['selfie_image'] = 'uploads/kyc/' . $filename;
        }

        // Update KYC status
        $validated['kyc_status'] = 'pending';
        $validated['kyc_submitted_at'] = now();

        $user->update($validated);

        return back()->with('success', 'KYC information submitted successfully! Pending admin verification.');
    }

    /**
     * Update bank details
     */
    public function updateBankDetails(Request $request)
    {
        $user = auth('web')->user();

        $validated = $request->validate([
            'bank_name' => 'required|string|max:200',
            'bank_account_name' => 'required|string|max:200',
            'bank_account_number' => 'required|string|max:50',
            'bank_swift_code' => 'nullable|string|max:20',
            'bank_iban' => 'nullable|string|max:50',
        ]);

        $user->update($validated);

        return back()->with('success', 'Bank details updated successfully!');
    }

    /**
     * Update crypto payout details
     */
    public function updateCryptoDetails(Request $request)
    {
        $user = auth('web')->user();

        $validated = $request->validate([
            'crypto_type' => 'required|in:BTC,ETH,USDT,BNB,TRX,BUSD',
            'crypto_wallet_address' => 'required|string|max:200',
            'crypto_network' => 'required|in:Bitcoin,Ethereum,Tron,BSC,Polygon',
        ]);

        $user->update($validated);

        return back()->with('success', 'Crypto payout details updated successfully!');
    }
}
