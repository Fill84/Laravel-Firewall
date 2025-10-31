<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration: create_firewall_logs_table
 * File: database/migrations/2024_01_01_000001_create_firewall_logs_table.php
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('firewall_logs', function (Blueprint $table) {
            $table->id();
            $table->string('ip_address', 45)->index();
            $table->string('event_type', 50)->index(); // suspicious_request, blocked_access_attempt
            $table->string('url', 2048);
            $table->string('path', 1024);
            $table->string('method', 10);
            $table->text('user_agent')->nullable();
            $table->text('referer')->nullable();
            $table->json('headers')->nullable();
            $table->json('query_params')->nullable();
            $table->json('post_data')->nullable();
            $table->json('server_data')->nullable();
            $table->json('geo_data')->nullable();
            $table->timestamp('created_at');

            $table->index('created_at');
            $table->index(['ip_address', 'event_type', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('firewall_logs');
    }
};
