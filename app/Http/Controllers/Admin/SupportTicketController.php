<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SupportTicket;
use App\Models\SupportReply;
use App\Models\Admin;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SupportTicketController extends Controller
{
    protected $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    public function index(Request $request)
    {
        $query = SupportTicket::with(['user', 'assignedTo', 'lastReplyBy'])
            ->latest('last_reply_at');

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by priority
        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        // Filter by category
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('ticket_number', 'like', "%{$search}%")
                  ->orWhere('subject', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($userQuery) use ($search) {
                      $userQuery->where('name', 'like', "%{$search}%")
                               ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by assigned admin
        if ($request->filled('assigned_to')) {
            $query->where('assigned_to', $request->assigned_to);
        }

        $tickets = $query->paginate(20);

        // Get statistics
        $stats = [
            'total' => SupportTicket::count(),
            'open' => SupportTicket::where('status', 'open')->count(),
            'in_progress' => SupportTicket::where('status', 'in_progress')->count(),
            'waiting_user' => SupportTicket::where('status', 'waiting_user')->count(),
            'closed' => SupportTicket::where('status', 'closed')->count(),
            'high_priority' => SupportTicket::whereIn('priority', ['high', 'urgent'])->where('status', '!=', 'closed')->count(),
        ];

        // Get admin users for assignment
        $adminUsers = Admin::where('is_active', true)->get();

        // Get categories for filter
        $categories = SupportTicket::distinct('category')->whereNotNull('category')->pluck('category');

        return view('admin.support.index', compact('tickets', 'stats', 'adminUsers', 'categories'));
    }

    public function show(SupportTicket $ticket)
    {
        $ticket->load(['user', 'assignedTo', 'replies.user']);
        
        // Get admin users for assignment
        $adminUsers = Admin::where('is_active', true)->get();
        
        return view('admin.support.show', compact('ticket', 'adminUsers'));
    }

    public function reply(Request $request, SupportTicket $ticket)
    {
        // Check if admin is authenticated
        $adminId = Auth::guard('admin')->id();
        if (!$adminId) {
            return back()->with('error', 'You must be logged in as an admin to reply to tickets.');
        }

        $validated = $request->validate([
            'message' => 'required|string|min:10',
            'is_internal' => 'boolean',
            'update_status' => 'nullable|in:open,in_progress,waiting_user,closed',
            'update_priority' => 'nullable|in:low,medium,high,urgent',
        ]);

        try {
            // Create reply - use admin guard to get admin ID
            $reply = SupportReply::create([
                'ticket_id' => $ticket->id,
                'user_id' => $adminId,
                'message' => $validated['message'],
                'is_admin' => true,
                'is_internal' => $request->boolean('is_internal', false),
            ]);

            // Update ticket status if requested
            if ($request->filled('update_status')) {
                $ticket->update(['status' => $request->update_status]);
            }

            // Update ticket priority if requested
            if ($request->filled('update_priority')) {
                $ticket->update(['priority' => $request->update_priority]);
            }

            // Notify user if this is not an internal note
            if (!$request->boolean('is_internal', false)) {
                $this->notificationService->notifySystem(
                    $ticket->user_id,
                    'Support Ticket Reply',
                    'Your support ticket #' . $ticket->ticket_number . ' has a new reply from our support team.',
                    [
                        'icon' => 'chat-dots',
                        'color' => 'info',
                        'url' => route('user.support.index'),
                    ]
                );
            }

            return redirect()->route('admin.support.show', $ticket)
                ->with('success', 'Reply sent successfully');
        } catch (\Exception $e) {
            \Log::error('Error creating support reply', [
                'ticket_id' => $ticket->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            
            return back()->with('error', 'Failed to send reply: ' . $e->getMessage());
        }
    }

    public function updateStatus(Request $request, SupportTicket $ticket)
    {
        $request->validate([
            'status' => 'required|in:open,in_progress,waiting_user,closed',
        ]);

        $oldStatus = $ticket->status;
        $ticket->update(['status' => $request->status]);

        // Notify user of status change
        $statusLabels = [
            'open' => 'Opened',
            'in_progress' => 'In Progress',
            'waiting_user' => 'Waiting for Your Response',
            'closed' => 'Closed',
        ];

        $this->notificationService->notifySystem(
            $ticket->user_id,
            'Ticket Status Updated',
            'Your support ticket #' . $ticket->ticket_number . ' status has been changed to: ' . $statusLabels[$request->status],
            [
                'icon' => 'ticket-perforated',
                'color' => $request->status === 'closed' ? 'success' : 'info',
                'url' => route('user.support.index'),
            ]
        );

        return redirect()->route('admin.support.show', $ticket)
            ->with('success', 'Ticket status updated successfully');
    }

    public function updatePriority(Request $request, SupportTicket $ticket)
    {
        $request->validate([
            'priority' => 'required|in:low,medium,high,urgent',
        ]);

        $ticket->update(['priority' => $request->priority]);

        return redirect()->route('admin.support.show', $ticket)
            ->with('success', 'Ticket priority updated successfully');
    }

    public function assign(Request $request, SupportTicket $ticket)
    {
        $request->validate([
            'assigned_to' => 'nullable|exists:admins,id',
        ]);

        $ticket->update(['assigned_to' => $request->assigned_to]);

        $message = $request->assigned_to 
            ? 'Ticket assigned successfully' 
            : 'Ticket assignment removed successfully';

        return redirect()->route('admin.support.show', $ticket)
            ->with('success', $message);
    }

    public function bulkAction(Request $request)
    {
        $request->validate([
            'tickets' => 'required|array',
            'tickets.*' => 'exists:support_tickets,id',
            'action' => 'required|in:assign,status,priority,delete',
            'value' => 'required_unless:action,delete',
        ]);

        $tickets = SupportTicket::whereIn('id', $request->tickets);

        switch ($request->action) {
            case 'assign':
                $tickets->update(['assigned_to' => $request->value]);
                $message = 'Tickets assigned successfully';
                break;
            
            case 'status':
                $tickets->update(['status' => $request->value]);
                $message = 'Ticket status updated successfully';
                break;
            
            case 'priority':
                $tickets->update(['priority' => $request->value]);
                $message = 'Ticket priority updated successfully';
                break;
            
            case 'delete':
                $tickets->delete();
                $message = 'Tickets deleted successfully';
                break;
        }

        return redirect()->route('admin.support.index')
            ->with('success', $message);
    }

    public function destroy(SupportTicket $ticket)
    {
        $ticket->delete();

        return redirect()->route('admin.support.index')
            ->with('success', 'Ticket deleted successfully');
    }
}