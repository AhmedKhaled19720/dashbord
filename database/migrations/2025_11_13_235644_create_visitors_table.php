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
        Schema::create('visitors', function (Blueprint $table) {
            $table->id();
            $table->string('ip_address', 45)->index();
            $table->string('user_agent')->nullable();
            $table->string('device_type')->nullable(); // desktop, mobile, tablet
            $table->string('browser')->nullable();
            $table->string('os')->nullable();
            $table->string('country')->nullable();
            $table->string('city')->nullable();
            $table->string('referrer')->nullable();
            $table->string('endpoint')->nullable(); // API endpoint accessed
            $table->string('method')->default('GET'); // HTTP method
            $table->integer('status_code')->default(200);
            $table->integer('response_time')->nullable(); // in milliseconds
            $table->json('request_data')->nullable(); // Request payload/data
            $table->json('response_data')->nullable(); // Response data (if needed)
            $table->boolean('is_api')->default(false); // API request or web request
            $table->string('api_key')->nullable()->index(); // API key if authenticated
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete(); // If authenticated user
            $table->timestamp('visited_at')->useCurrent();
            $table->timestamps();
            
            // Indexes for better query performance
            $table->index(['ip_address', 'visited_at']);
            $table->index(['is_api', 'visited_at']);
            $table->index(['api_key', 'visited_at']);
            $table->index('visited_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('visitors');
    }
};
