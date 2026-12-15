<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('applications', function (Blueprint $table) {
            $table->uuid('application_id')->primary();
            $table->foreignUuid('opportunity_id')->constrained('opportunities', 'opportunity_id')->cascadeOnDelete();
            $table->foreignUuid('citizen_id')->constrained('users', 'user_id')->cascadeOnDelete();
            $table->decimal('match_score', 5, 2)->nullable();
            $table->text('cover_note')->nullable();
            $table->enum('status', ['pending', 'shortlisted', 'accepted', 'rejected'])->default('pending');
            $table->timestamp('applied_at')->useCurrent();

            $table->unique(['opportunity_id', 'citizen_id'], 'uq_app_opp_citizen');
            $table->index(['opportunity_id', 'status', 'match_score'], 'idx_app_opp_status_score');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};