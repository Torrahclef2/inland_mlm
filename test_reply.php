<?php

require __DIR__ . '/vendor/autoload.php';

$app = require __DIR__ . '/bootstrap/app.php';

$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

try {
    $ticket = \App\Models\SupportTicket::find(1);
    if (!$ticket) {
        echo "Ticket not found\n";
        exit;
    }

    echo "Creating reply for ticket: " . $ticket->ticket_number . "\n";
    
    $reply = \App\Models\SupportReply::create([
        'ticket_id' => 1,
        'user_id' => 1,
        'message' => 'This is a test reply from admin',
        'is_admin' => true,
        'is_internal' => false,
    ]);

    echo "Reply created successfully with ID: " . $reply->id . "\n";
    echo "Ticket updated - last_reply_at: " . $ticket->fresh()->last_reply_at . "\n";
    echo "Ticket updated - last_reply_by: " . $ticket->fresh()->last_reply_by . "\n";
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo $e->getTraceAsString();
}
