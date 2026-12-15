<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('audit_moderation_logs', function (Blueprint $table) {
            $table->uuid('log_id')->primary();
            $table->foreignUuid('admin_id')->constrained('users', 'user_id')->restrictOnDelete();
            $table->string('target_entity_type', 50);
            $table->uuid('target_entity_id');
            $table->enum('action_taken', ['verify', 'reject', 'suspend', 'delete']);
            $table->text('reason');
            $table->timestamp('logged_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_moderation_logs');
    }
};