<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\KYCInfoRequest;
use App\Services\NotificationService;
use Illuminate\Http\Request;

class KYCController extends Controller
{
    protected $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    /**
     * Display KYC requests listing
     */
    public function index(Request $request)
    {
        $query = User::whereNotNull('kyc_status');

        // Filter by status
        if ($request->filled('status')) {
            $query->where('kyc_status', $request->status);
        }

        // Filter by search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('id_number', 'like', "%{$search}%");
            });
        }

        // Sort by submitted date (newest first)
        $query->orderBy('kyc_submitted_at', 'desc')->orderBy('updated_at', 'desc');

        $kycRequests = $query->paginate(20);

        // Count by status
        $stats = [
            'total' => User::whereNotNull('kyc_status')->count(),
            'pending' => User::where('kyc_status', 'pending')->count(),
            'verified' => User::where('kyc_status', 'verified')->count(),
            'rejected' => User::where('kyc_status', 'rejected')->count(),
        ];

        return view('admin.kyc.index', compact('kycRequests', 'stats'));
    }

    /**
     * Show KYC details for review
     */
    public function show(User $user)
    {
        // Ensure user has KYC data
        if (!$user->kyc_status) {
            abort(404);
        }

        return view('admin.kyc.show', compact('user'));
    }

    /**
     * Approve KYC
     */
    public function approve(Request $request, User $user)
    {
        if (!$user->kyc_status) {
            abort(404);
        }

        // Update user KYC status
        $user->update([
            'kyc_status' => 'verified',
            'kyc_verified_at' => now(),
        ]);

        // Notify user
        $this->notificationService->notifySystem(
            $user->id,
            'KYC Verification Approved',
            'Your identity verification (KYC) has been successfully approved. You can now enjoy full platform features.',
            [
                'icon' => 'check-circle-fill',
                'color' => 'success',
                'url' => route('user.profile.index'),
            ]
        );

        return redirect()->route('admin.kyc.index')
                       ->with('success', 'KYC request #' . $user->id . ' has been approved.');
    }

    /**
     * Reject KYC with reason
     */
    public function reject(Request $request, User $user)
    {
        if (!$user->kyc_status) {
            abort(404);
        }

        $validated = $request->validate([
            'reason' => 'required|string|min:10|max:500',
        ]);

        // Update user KYC status
        $user->update([
            'kyc_status' => 'rejected',
            'kyc_rejection_reason' => $validated['reason'],
        ]);

        // Notify user
        $this->notificationService->notifySystem(
            $user->id,
            'KYC Verification Rejected',
            'Your identity verification (KYC) was rejected. Reason: ' . $validated['reason'] . '. Please update your information and resubmit.',
            [
                'icon' => 'x-circle-fill',
                'color' => 'danger',
                'url' => route('user.profile.index'),
            ]
        );

        return redirect()->route('admin.kyc.index')
                       ->with('success', 'KYC request #' . $user->id . ' has been rejected.');
    }

    /**
     * Request additional information
     */
    public function requestInfo(Request $request, User $user)
    {
        if (!$user->kyc_status) {
            abort(404);
        }

        $validated = $request->validate([
            'message' => 'required|string|min:10|max:500',
        ]);

        // Save to information requests history
        KYCInfoRequest::create([
            'user_id' => $user->id,
            'message' => $validated['message'],
            'status' => 'pending',
        ]);

        // Update status to pending with additional info request
        $user->update([
            'kyc_status' => 'pending',
        ]);

        // Notify user
        $this->notificationService->notifySystem(
            $user->id,
            'Additional Information Required for KYC',
            'We need additional information to verify your identity. Please update your KYC information: ' . $validated['message'],
            [
                'icon' => 'info-circle-fill',
                'color' => 'warning',
                'url' => route('user.profile.index'),
            ]
        );

        return redirect()->route('admin.kyc.show', $user->id)
                       ->with('success', 'Additional information request sent to user.');
    }

    /**
     * Bulk action for multiple KYC requests
     */
    public function bulkAction(Request $request)
    {
        $validated = $request->validate([
            'action' => 'required|in:approve,reject',
            'ids' => 'required|string',
        ]);

        $userIds = array_map('intval', explode(',', $validated['ids']));
        $users = User::whereIn('id', $userIds)->get();
        $count = 0;

        foreach ($users as $user) {
            if ($validated['action'] === 'approve') {
                $user->update([
                    'kyc_status' => 'verified',
                    'kyc_verified_at' => now(),
                ]);

                $this->notificationService->notifySystem(
                    $user->id,
                    'KYC Verification Approved',
                    'Your identity verification (KYC) has been successfully approved.',
                    [
                        'icon' => 'check-circle-fill',
                        'color' => 'success',
                        'url' => route('user.profile.index'),
                    ]
                );
            } elseif ($validated['action'] === 'reject') {
                $user->update([
                    'kyc_status' => 'rejected',
                ]);

                $this->notificationService->notifySystem(
                    $user->id,
                    'KYC Verification Rejected',
                    'Your KYC request has been rejected. Please review your information and resubmit.',
                    [
                        'icon' => 'x-circle-fill',
                        'color' => 'danger',
                        'url' => route('user.profile.index'),
                    ]
                );
            }
            $count++;
        }

        return redirect()->route('admin.kyc.index')
                       ->with('success', $count . ' KYC request(s) have been ' . $validated['action'] . 'ed.');
    }
}
