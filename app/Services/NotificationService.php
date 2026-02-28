<?php

namespace App\Services;

use App\Models\Notification;

class NotificationService
{
    /**
     * Create a notification for a user
     */
    public function create($userId, $type, $title, $message, $options = [])
    {
        return Notification::create([
            'user_id' => $userId,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'icon' => $options['icon'] ?? $this->getDefaultIcon($type),
            'color' => $options['color'] ?? $this->getDefaultColor($type),
            'link' => $options['link'] ?? null,
        ]);
    }

    /**
     * Create commission notification
     */
    public function notifyCommissionEarned($userId, $amount, $fromUser)
    {
        return $this->create(
            $userId,
            'commission',
            'New Commission Earned',
            "You earned $" . number_format($amount, 2) . " from " . $fromUser,
            [
                'icon' => 'cash-coin',
                'color' => 'success',
                'link' => route('user.commissions'),
            ]
        );
    }

    /**
     * Create locked commission notification
     */
    public function notifyLockedCommission($userId, $amount, $reason)
    {
        return $this->create(
            $userId,
            'commission',
            'Commission Locked',
            "You have $" . number_format($amount, 2) . " pending. " . $reason,
            [
                'icon' => 'lock',
                'color' => 'warning',
                'link' => route('user.packages.index'),
            ]
        );
    }

    /**
     * Create commission released notification
     */
    public function notifyCommissionReleased($userId, $amount, $count)
    {
        return $this->create(
            $userId,
            'commission',
            'Commissions Released!',
            "$" . number_format($amount, 2) . " from " . $count . " locked commission(s) has been credited to your wallet",
            [
                'icon' => 'unlock',
                'color' => 'success',
                'link' => route('user.commissions'),
            ]
        );
    }

    /**
     * Create referral notification
     */
    public function notifyNewReferral($userId, $referralName)
    {
        return $this->create(
            $userId,
            'referral',
            'New Team Member',
            $referralName . ' joined your network',
            [
                'icon' => 'person-plus',
                'color' => 'info',
                'link' => route('user.genealogy'),
            ]
        );
    }

    /**
     * Create withdrawal notification
     */
    public function notifyWithdrawal($userId, $amount, $status)
    {
        $messages = [
            'pending' => 'Your withdrawal of $' . number_format($amount, 2) . ' is being processed',
            'approved' => 'Your withdrawal of $' . number_format($amount, 2) . ' has been approved',
            'completed' => 'Your withdrawal of $' . number_format($amount, 2) . ' has been completed',
            'rejected' => 'Your withdrawal of $' . number_format($amount, 2) . ' was rejected',
        ];

        $colors = [
            'pending' => 'warning',
            'approved' => 'info',
            'completed' => 'success',
            'rejected' => 'danger',
        ];

        return $this->create(
            $userId,
            'withdrawal',
            'Withdrawal ' . ucfirst($status),
            $messages[$status] ?? 'Withdrawal status update',
            [
                'icon' => 'arrow-up-circle',
                'color' => $colors[$status] ?? 'primary',
                'link' => route('user.withdrawals.index'),
            ]
        );
    }

    /**
     * Create deposit notification
     */
    public function notifyDeposit($userId, $amount, $status)
    {
        $title = $status === 'completed' ? 'Deposit Successful' : 'Deposit Pending';
        $message = 'Your deposit of $' . number_format($amount, 2) . ' is ' . $status;

        return $this->create(
            $userId,
            'deposit',
            $title,
            $message,
            [
                'icon' => 'arrow-down-circle',
                'color' => $status === 'completed' ? 'success' : 'warning',
                'link' => route('user.wallet.index'),
            ]
        );
    }

    /**
     * Create package purchase notification
     */
    public function notifyPackagePurchase($userId, $packageName, $amount)
    {
        return $this->create(
            $userId,
            'package',
            'Package Activated',
            'Your ' . $packageName . ' package ($' . number_format($amount, 2) . ') is now active',
            [
                'icon' => 'box-seam',
                'color' => 'primary',
                'link' => route('user.packages.index'),
            ]
        );
    }

    /**
     * Create system notification
     */
    public function notifySystem($userId, $title, $message, $options = [])
    {
        return $this->create(
            $userId,
            'system',
            $title,
            $message,
            array_merge([
                'icon' => 'bell',
                'color' => 'primary',
            ], $options)
        );
    }

    /**
     * Get default icon for notification type
     */
    private function getDefaultIcon($type)
    {
        $icons = [
            'commission' => 'cash-coin',
            'referral' => 'person-plus',
            'withdrawal' => 'arrow-up-circle',
            'deposit' => 'arrow-down-circle',
            'package' => 'box-seam',
            'system' => 'bell',
        ];

        return $icons[$type] ?? 'bell';
    }

    /**
     * Get default color for notification type
     */
    private function getDefaultColor($type)
    {
        $colors = [
            'commission' => 'success',
            'referral' => 'info',
            'withdrawal' => 'warning',
            'deposit' => 'success',
            'package' => 'primary',
            'system' => 'primary',
        ];

        return $colors[$type] ?? 'primary';
    }

    /**
     * Mark all notifications as read for a user
     */
    public function markAllAsRead($userId)
    {
        return Notification::where('user_id', $userId)
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now(),
            ]);
    }

    /**
     * Delete old read notifications
     */
    public function cleanupOldNotifications($days = 30)
    {
        return Notification::where('is_read', true)
            ->where('read_at', '<', now()->subDays($days))
            ->delete();
    }
}
