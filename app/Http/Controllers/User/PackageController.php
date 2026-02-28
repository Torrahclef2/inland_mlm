<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Models\PackageSubscription;
use App\Models\Transaction;
use App\Models\Setting;
use App\Services\CommissionService;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PackageController extends Controller
{
    protected $commissionService;
    protected $notificationService;

    public function __construct(CommissionService $commissionService, NotificationService $notificationService)
    {
        $this->commissionService = $commissionService;
        $this->notificationService = $notificationService;
    }

    /**
     * Display all packages
     */
    public function index()
    {
        $packages = Package::where('is_active', true)->orderBy('price')->get();
        $user = auth('web')->user();
        
        // Get user's active subscription if any
        $activeSubscription = PackageSubscription::where('user_id', $user->id)
            ->where('status', 'active')
            ->with('package')
            ->first();

        return view('user.packages.index', compact('packages', 'user', 'activeSubscription'));
    }

    /**
     * Subscribe to a package (or upgrade)
     */
    public function subscribe(Request $request, Package $package)
    {
        $user = auth('web')->user();

        // Check if KYC enforcement is enabled
        $kycEnforced = Setting::get('kyc_enforcement', true);
        if ($kycEnforced && $user->kyc_status !== 'verified') {
            return back()->with('error', 'Please complete KYC verification before purchasing a package. Visit your profile to submit KYC documents.');
        }

        // Check if package is active
        if (!$package->is_active) {
            return back()->with('error', 'This package is not available.');
        }

        // Check for active subscription
        $activeSubscription = PackageSubscription::where('user_id', $user->id)
            ->where('status', 'active')
            ->first();

        // If user has active subscription to the same package
        if ($activeSubscription && $activeSubscription->package_id == $package->id) {
            return back()->with('error', 'You already have an active subscription to this package.');
        }

        // Check wallet balance
        if ($user->wallet_balance < $package->price) {
            return back()->with('error', 'Insufficient wallet balance. Please deposit funds first.');
        }

        DB::beginTransaction();
        try {
            // Mark old subscription as upgraded if exists
            if ($activeSubscription) {
                $activeSubscription->update(['status' => 'upgraded']);
            }

            // Deduct from wallet
            $user->wallet_balance -= $package->price;
            $user->package_id = $package->id;
            
            // Add to user's personal volume (PV)
            $user->personal_volume += $package->business_volume;
            $user->save();

            // Determine if this is first purchase
            $isFirstPurchase = !PackageSubscription::where('user_id', $user->id)->exists();

            // Create new subscription record
            PackageSubscription::create([
                'user_id' => $user->id,
                'package_id' => $package->id,
                'amount_paid' => $package->price,
                'status' => 'active',
                'activated_at' => now(),
                'is_first_purchase' => $isFirstPurchase,
            ]);

            // Record transaction
            Transaction::create([
                'user_id' => $user->id,
                'type' => 'package_purchase',
                'amount' => $package->price,
                'transaction_type' => 'package_purchase',
                'description' => ($activeSubscription ? 'Upgraded to ' : 'Purchased ') . $package->name . ' package (BV: ' . number_format($package->business_volume, 0) . ')',
                'status' => 'completed',
                'reference' => 'PKG-' . strtoupper(uniqid()),
            ]);

            // Process commissions ONLY if this is the first package purchase
            if ($isFirstPurchase && $user->sponsor_id) {
                $this->commissionService->processDirectReferralCommission($user->id);
            }

            // Update business volume (BV) in upline binary tree if user has parent
            if ($user->parent_id && $user->position) {
                $this->commissionService->updateBusinessVolume(
                    $user->id, 
                    $package->business_volume, 
                    $user->position
                );
            }

            // Release any pending commissions when user activates their package
            $this->commissionService->releasePendingCommissions($user->id);

            // Create notification for package purchase
            $this->notificationService->notifyPackagePurchase(
                $user->id,
                $package->name,
                $package->price
            );

            DB::commit();

            $message = $activeSubscription 
                ? 'Package upgraded successfully!' 
                : 'Package subscribed successfully!';

            return redirect()->route('user.dashboard')->with('success', $message);
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to process package subscription. Please try again.');
        }
    }
}
