<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('opportunities', function (Blueprint $table) {
            $table->uuid('opportunity_id')->primary();
            $table->foreignUuid('provider_id')->constrained('provider_profiles', 'provider_id')->cascadeOnDelete();
            $table->string('title', 200);
            $table->enum('category', ['remote_job', 'training', 'local_project', 'living_aid']);
            $table->text('description');
            $table->json('required_skills')->nullable();
            $table->date('deadline');
            $table->enum('status', ['open', 'closed', 'suspended'])->default('open');
            $table->timestamps();

            $table->index(['category', 'status', 'deadline'], 'idx_opp_cat_status_deadline');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('opportunities');
    }
};