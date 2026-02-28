<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SupportReply extends Model
{
    protected $fillable = [
        'ticket_id',
        'user_id',
        'message',
        'is_admin',
        'is_internal',
        'attachments',
    ];

    protected $casts = [
        'is_admin' => 'boolean',
        'is_internal' => 'boolean',
        'attachments' => 'array',
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::created(function ($reply) {
            // Update ticket's last reply info
            $reply->ticket->update([
                'last_reply_at' => $reply->created_at,
                'last_reply_by' => $reply->user_id,
            ]);
            
            // Auto-update ticket status based on who replied
            if ($reply->is_admin && $reply->ticket->status === 'open') {
                $reply->ticket->update(['status' => 'waiting_user']);
            } elseif (!$reply->is_admin && $reply->ticket->status === 'waiting_user') {
                $reply->ticket->update(['status' => 'in_progress']);
            }
        });
    }

    public function ticket(): BelongsTo
    {
        return $this->belongsTo(SupportTicket::class, 'ticket_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getTimeAgoAttribute()
    {
        return $this->created_at->diffForHumans();
    }
}