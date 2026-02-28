<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;

class SupportTicket extends Model
{
    protected $fillable = [
        'user_id',
        'ticket_number',
        'subject',
        'message',
        'status',
        'priority',
        'category',
        'assigned_to',
        'last_reply_at',
        'last_reply_by',
    ];

    protected $casts = [
        'last_reply_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($ticket) {
            $ticket->ticket_number = self::generateTicketNumber();
            $ticket->last_reply_at = now();
            $ticket->last_reply_by = $ticket->user_id;
        });
    }

    public static function generateTicketNumber()
    {
        $prefix = 'TKT';
        $timestamp = now()->format('ymd');
        $random = str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
        
        do {
            $ticketNumber = $prefix . '-' . $timestamp . '-' . $random;
            $random = str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
        } while (self::where('ticket_number', $ticketNumber)->exists());
        
        return $ticketNumber;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function assignedTo(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'assigned_to');
    }

    public function lastReplyBy(): BelongsTo
    {
        // This could be either Admin or User, but we'll return the User relationship
        // The actual type is determined by the is_admin flag in the reply
        return $this->belongsTo(User::class, 'last_reply_by');
    }

    public function replies(): HasMany
    {
        return $this->hasMany(SupportReply::class, 'ticket_id');
    }

    public function publicReplies(): HasMany
    {
        return $this->hasMany(SupportReply::class, 'ticket_id')->where('is_internal', false);
    }

    public function getStatusColorAttribute()
    {
        return match($this->status) {
            'open' => 'bg-blue-100 text-blue-800',
            'in_progress' => 'bg-yellow-100 text-yellow-800',
            'waiting_user' => 'bg-purple-100 text-purple-800',
            'closed' => 'bg-green-100 text-green-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }

    public function getPriorityColorAttribute()
    {
        return match($this->priority) {
            'low' => 'bg-gray-100 text-gray-800',
            'medium' => 'bg-blue-100 text-blue-800',
            'high' => 'bg-orange-100 text-orange-800',
            'urgent' => 'bg-red-100 text-red-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }

    public function getTimeAgoAttribute()
    {
        return $this->created_at->diffForHumans();
    }

    public function getLastReplyTimeAgoAttribute()
    {
        return $this->last_reply_at ? $this->last_reply_at->diffForHumans() : null;
    }

    public function scopeOpen($query)
    {
        return $query->where('status', 'open');
    }

    public function scopeInProgress($query)
    {
        return $query->where('status', 'in_progress');
    }

    public function scopeWaitingUser($query)
    {
        return $query->where('status', 'waiting_user');
    }

    public function scopeClosed($query)
    {
        return $query->where('status', 'closed');
    }

    public function scopeHighPriority($query)
    {
        return $query->whereIn('priority', ['high', 'urgent']);
    }

    public function hasNewUserReplies()
    {
        // Check if the latest reply is from the user (not admin)
        $latestReply = $this->replies()->latest()->first();
        return $latestReply && !$latestReply->is_admin;
    }
}