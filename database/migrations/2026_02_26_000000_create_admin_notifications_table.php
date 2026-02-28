<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('admin_notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('admin_id')->nullable()->constrained('admins')->onDelete('cascade');
            $table->string('type'); // kyc_request, support_ticket, support_reply, deposit, withdrawal, system
            $table->string('title');
            $table->text('message');
            $table->string('icon')->nullable(); // Bootstrap icon class
            $table->string('color')->default('primary'); // primary, success, warning, danger, info
            $table->string('link')->nullable(); // URL to redirect when clicked
            $table->unsignedBigInteger('related_id')->nullable(); // ID of related resource (KYC, Ticket, etc)
            $table->string('related_type')->nullable(); // Type of related resource
            $table->boolean('is_read')->default(false);
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
            
            // Indexes for performance
            $table->index(['admin_id', 'is_read']);
            $table->index('type');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admin_notifications');
    }
};
