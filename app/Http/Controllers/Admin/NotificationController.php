<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminNotification;
use App\Services\AdminNotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    /**
     * Get unread notifications count
     */
    public function count()
    {
        $count = AdminNotificationService::getUnreadCount(Auth::guard('admin')->id());
        return response()->json(['count' => $count]);
    }

    /**
     * Get recent notifications
     */
    public function recent(Request $request)
    {
        $limit = $request->input('limit', 10);
        $notifications = AdminNotificationService::getRecentNotifications(
            Auth::guard('admin')->id(),
            $limit
        );

        return response()->json($notifications);
    }

    /**
     * Show all notifications
     */
    public function index()
    {
        $notifications = AdminNotification::where('admin_id', Auth::guard('admin')->id())
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('admin.notifications.index', compact('notifications'));
    }

    /**
     * Mark a notification as read
     */
    public function markAsRead($id)
    {
        $notification = AdminNotification::where('admin_id', Auth::guard('admin')->id())
            ->findOrFail($id);

        $notification->markAsRead();

        if ($notification->link) {
            return redirect($notification->link);
        }

        return redirect()->route('admin.notifications.index');
    }

    /**
     * Mark all notifications as read
     */
    public function markAllAsRead()
    {
        AdminNotificationService::markAllAsRead(Auth::guard('admin')->id());

        return response()->json(['success' => true]);
    }

    /**
     * Delete a notification
     */
    public function destroy($id)
    {
        $notification = AdminNotification::where('admin_id', Auth::guard('admin')->id())
            ->findOrFail($id);

        $notification->delete();

        return redirect()->back()->with('success', 'Notification deleted');
    }

    /**
     * Clear all notifications
     */
    public function clearAll()
    {
        AdminNotification::where('admin_id', Auth::guard('admin')->id())->delete();

        return redirect()->back()->with('success', 'All notifications cleared');
    }
}
