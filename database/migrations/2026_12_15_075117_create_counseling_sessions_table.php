<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('counseling_sessions', function (Blueprint $table) {
            $table->uuid('session_id')->primary();
            $table->foreignUuid('citizen_id')->constrained('users', 'user_id')->cascadeOnDelete();
            $table->foreignUuid('specialist_id')->constrained('specialist_profiles', 'specialist_id')->cascadeOnDelete();
            $table->foreignUuid('slot_id')->unique()->constrained('availability_slots', 'slot_id')->cascadeOnDelete();
            $table->enum('session_type', ['individual', 'group'])->default('individual');
            $table->enum('status', ['scheduled', 'completed', 'cancelled', 'no_show'])->default('scheduled');
            $table->string('meeting_link', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('counseling_sessions');
    }
};