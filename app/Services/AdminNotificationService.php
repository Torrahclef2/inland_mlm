<?php

namespace App\Services;

use App\Models\AdminNotification;

class AdminNotificationService
{
    /**
     * Notify admins about a new KYC request
     */
    public static function notifyKYCRequest($userId, $userName)
    {
        AdminNotification::notifyAdmins(
            type: 'kyc_request',
            title: 'New KYC Verification Request',
            message: $userName . ' has submitted a KYC verification request.',
            options: [
                'icon' => 'bi-file-check',
                'color' => 'warning',
                'link' => route('admin.support.index'), // You may need to update this to KYC route
                'related_id' => $userId,
                'related_type' => 'kyc_request',
            ]
        );
    }

    /**
     * Notify admins about a new support ticket
     */
    public static function notifySupportTicket($ticketId, $userName, $subject)
    {
        AdminNotification::notifyAdmins(
            type: 'support_ticket',
            title: 'New Support Ticket',
            message: $userName . ' opened a support ticket: ' . $subject,
            options: [
                'icon' => 'bi-chat-left-dots',
                'color' => 'info',
                'link' => route('admin.support.show', $ticketId),
                'related_id' => $ticketId,
                'related_type' => 'support_ticket',
            ]
        );
    }

    /**
     * Notify admins about a support ticket reply
     */
    public static function notifySupportReply($ticketId, $userName, $subject)
    {
        AdminNotification::notifyAdmins(
            type: 'support_reply',
            title: 'Support Ticket Reply',
            message: $userName . ' replied to: ' . $subject,
            options: [
                'icon' => 'bi-chat-dots',
                'color' => 'info',
                'link' => route('admin.support.show', $ticketId),
                'related_id' => $ticketId,
                'related_type' => 'support_ticket',
            ]
        );
    }

    /**
     * Notify admins about a new deposit
     */
    public static function notifyDeposit($transactionId, $userName, $amount, $method)
    {
        AdminNotification::notifyAdmins(
            type: 'deposit',
            title: 'New Deposit Request',
            message: $userName . ' requested a deposit of ' . currency($amount) . ' via ' . $method,
            options: [
                'icon' => 'bi-arrow-down-circle',
                'color' => 'success',
                'link' => route('admin.deposits.show', $transactionId),
                'related_id' => $transactionId,
                'related_type' => 'deposit',
            ]
        );
    }

    /**
     * Notify admins about a deposit approval
     */
    public static function notifyDepositApproved($transactionId, $userName, $amount)
    {
        AdminNotification::notifyAdmins(
            type: 'deposit_approved',
            title: 'Deposit Approved',
            message: 'Deposit of ' . currency($amount) . ' from ' . $userName . ' has been approved.',
            options: [
                'icon' => 'bi-check-circle',
                'color' => 'success',
                'link' => route('admin.deposits.show', $transactionId),
                'related_id' => $transactionId,
                'related_type' => 'deposit',
            ]
        );
    }

    /**
     * Notify admins about a new withdrawal request
     */
    public static function notifyWithdrawal($withdrawalId, $userName, $amount, $method)
    {
        AdminNotification::notifyAdmins(
            type: 'withdrawal',
            title: 'New Withdrawal Request',
            message: $userName . ' requested a withdrawal of ' . currency($amount) . ' to ' . $method,
            options: [
                'icon' => 'bi-arrow-up-circle',
                'color' => 'warning',
                'link' => route('admin.withdrawals.show', $withdrawalId),
                'related_id' => $withdrawalId,
                'related_type' => 'withdrawal',
            ]
        );
    }

    /**
     * Notify admins about a withdrawal approval
     */
    public static function notifyWithdrawalApproved($withdrawalId, $userName, $amount)
    {
        AdminNotification::notifyAdmins(
            type: 'withdrawal_approved',
            title: 'Withdrawal Approved',
            message: 'Withdrawal of ' . currency($amount) . ' for ' . $userName . ' has been approved.',
            options: [
                'icon' => 'bi-check-circle',
                'color' => 'success',
                'link' => route('admin.withdrawals.show', $withdrawalId),
                'related_id' => $withdrawalId,
                'related_type' => 'withdrawal',
            ]
        );
    }

    /**
     * Notify admins about a withdrawal rejection
     */
    public static function notifyWithdrawalRejected($withdrawalId, $userName, $amount, $reason = null)
    {
        $message = 'Withdrawal of ' . currency($amount) . ' for ' . $userName . ' has been rejected.';
        if ($reason) {
            $message .= ' Reason: ' . $reason;
        }

        AdminNotification::notifyAdmins(
            type: 'withdrawal_rejected',
            title: 'Withdrawal Rejected',
            message: $message,
            options: [
                'icon' => 'bi-x-circle',
                'color' => 'danger',
                'link' => route('admin.withdrawals.show', $withdrawalId),
                'related_id' => $withdrawalId,
                'related_type' => 'withdrawal',
            ]
        );
    }

    /**
     * Get unread notifications count for admin
     */
    public static function getUnreadCount($adminId = null)
    {
        $query = AdminNotification::unread();
        
        if ($adminId) {
            $query->where('admin_id', $adminId);
        }
        
        return $query->count();
    }

    /**
     * Get recent notifications for admin
     */
    public static function getRecentNotifications($adminId, $limit = 10)
    {
        return AdminNotification::where('admin_id', $adminId)
            ->recent($limit)
            ->get();
    }

    /**
     * Mark all notifications as read for admin
     */
    public static function markAllAsRead($adminId)
    {
        return AdminNotification::where('admin_id', $adminId)
            ->unread()
            ->update([
                'is_read' => true,
                'read_at' => now(),
            ]);
    }
}
