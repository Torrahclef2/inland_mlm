<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\SupportTicket;
use App\Models\SupportReply;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SupportController extends Controller
{
    protected $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    /**
     * Show support page with user's tickets
     */
    public function index()
    {
        $user = auth('web')->user();
        
        // Get user's tickets with replies
        $tickets = SupportTicket::with(['replies.user'])
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        
        // Calculate stats
        $stats = [
            'total' => $tickets->total(),
            'open' => SupportTicket::where('user_id', $user->id)->where('status', 'open')->count(),
            'closed' => SupportTicket::where('user_id', $user->id)->where('status', 'closed')->count(),
        ];
        
        return view('user.support.index', compact('user', 'tickets', 'stats'));
    }

    /**
     * Show single ticket with replies
     */
    public function show(SupportTicket $ticket)
    {
        $user = auth('web')->user();

        // Ensure user owns the ticket
        if ($ticket->user_id !== $user->id) {
            abort(404);
        }

        // Load replies
        $ticket->load(['replies.user']);

        return view('user.support.show', compact('ticket', 'user'));
    }

    /**
     * Submit new support ticket
     */
    public function submitTicket(Request $request)
    {
        $validated = $request->validate([
            'category' => 'required|string|max:50',
            'priority' => 'required|in:low,medium,high,urgent',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|min:10',
            'attachments.*' => 'nullable|file|max:5120|mimes:pdf,doc,docx,txt,jpg,jpeg,png,gif',
        ]);

        $user = auth('web')->user();
        
        // Handle file uploads
        $attachments = [];
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $path = $file->store('support-attachments', 'public');
                $attachments[] = [
                    'name' => $file->getClientOriginalName(),
                    'path' => $path,
                    'size' => $file->getSize(),
                    'type' => $file->getMimeType(),
                ];
            }
        }

        // Create the ticket
        $ticket = SupportTicket::create([
            'user_id' => $user->id,
            'subject' => $validated['subject'],
            'message' => $validated['message'],
            'category' => $validated['category'],
            'priority' => $validated['priority'],
            'status' => 'open',
            'attachments' => $attachments ? json_encode($attachments) : null,
        ]);

        // Send notification to user
        $this->notificationService->notifySystem(
            $user->id,
            'Support Ticket Created',
            'Your ticket #' . $ticket->ticket_number . ' has been submitted successfully. We will respond soon.',
            [
                'icon' => 'ticket-perforated',
                'color' => 'success',
                'url' => route('user.support.index'),
            ]
        );

        // Notify all admins about new ticket
        \App\Services\AdminNotificationService::notifySupportTicket(
            $ticket->id,
            $user->name,
            $validated['subject']
        );

        return back()->with('success', 'Support ticket #' . $ticket->ticket_number . ' submitted successfully! We will get back to you soon.');
    }

    /**
     * Reply to a ticket
     */
    public function reply(Request $request, SupportTicket $ticket)
    {
        // Ensure user owns the ticket
        if ($ticket->user_id !== auth('web')->id()) {
            abort(404);
        }

        $validated = $request->validate([
            'message' => 'required|string|min:10',
        ]);

        $user = auth('web')->user();

        // Create the reply
        $reply = SupportReply::create([
            'ticket_id' => $ticket->id,
            'user_id' => auth('web')->id(),
            'message' => $validated['message'],
            'is_admin' => false,
            'is_internal' => false,
        ]);

        // Update ticket status to waiting_user (user replied)
        $ticket->update(['status' => 'in_progress', 'last_reply_at' => now(), 'last_reply_by' => $user->id]);

        // Notify all admins about the reply
        \App\Services\AdminNotificationService::notifySupportReply(
            $ticket->id,
            $user->name,
            $ticket->subject
        );

        return back()->with('success', 'Your reply has been added to ticket #' . $ticket->ticket_number);
    }
}
