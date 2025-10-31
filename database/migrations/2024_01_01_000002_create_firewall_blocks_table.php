<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration: create_firewall_blocks_table
 * File: database/migrations/2024_01_01_000002_create_firewall_blocks_table.php
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('firewall_blocks', function (Blueprint $table) {
            $table->id();
            $table->string('ip_address', 45)->unique();
            $table->boolean('is_blocked')->default(true)->index();
            $table->integer('attempt_count')->default(1);
            $table->timestamp('blocked_at')->nullable();
            $table->timestamp('unblocked_at')->nullable();
            $table->unsignedBigInteger('unblocked_by')->nullable(); // admin user id
            $table->text('admin_notes')->nullable();
            $table->timestamps();

            $table->index(['is_blocked', 'blocked_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('firewall_blocks');
    }
};
