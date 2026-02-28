<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('content')->nullable();
            $table->text('meta_description')->nullable();
            $table->string('meta_keywords')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('order')->default(0);
            $table->timestamps();
        });

        // Insert default pages
        DB::table('pages')->insert([
            [
                'title' => 'Home',
                'slug' => 'home',
                'content' => '<h1>Welcome to Our MLM Platform</h1><p>Build your financial freedom with our proven network marketing system.</p>',
                'meta_description' => 'Join our MLM platform and start building your network today',
                'is_active' => true,
                'order' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'About Us',
                'slug' => 'about',
                'content' => '<h1>About Us</h1><p>We are a leading network marketing platform dedicated to helping entrepreneurs succeed.</p>',
                'meta_description' => 'Learn more about our company and mission',
                'is_active' => true,
                'order' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'How It Works',
                'slug' => 'how-it-works',
                'content' => '<h1>How It Works</h1><p>Our simple 3-step process: 1. Join 2. Build Your Team 3. Earn Commissions</p>',
                'meta_description' => 'Discover how our MLM system works',
                'is_active' => true,
                'order' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Contact Us',
                'slug' => 'contact',
                'content' => '<h1>Contact Us</h1><p>Get in touch with our support team.</p>',
                'meta_description' => 'Contact our support team',
                'is_active' => true,
                'order' => 4,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pages');
    }
};
