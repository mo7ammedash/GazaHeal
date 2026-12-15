<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recovery_plans_notes', function (Blueprint $table) {
            $table->uuid('note_id')->primary();
            $table->foreignUuid('profile_id')->constrained('recovery_profiles', 'profile_id')->cascadeOnDelete();
            $table->foreignUuid('specialist_id')->constrained('specialist_profiles', 'specialist_id')->cascadeOnDelete();
            $table->foreignUuid('session_id')->nullable()->constrained('counseling_sessions', 'session_id')->nullOnDelete();
            $table->text('action_goals');
            $table->text('clinical_notes')->nullable();
            $table->enum('progress_status', ['initial', 'in_progress', 'milestone_reached', 'closed'])->default('in_progress');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recovery_plans_notes');
    }
};