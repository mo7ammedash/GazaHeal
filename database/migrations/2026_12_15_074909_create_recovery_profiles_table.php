<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recovery_profiles', function (Blueprint $table) {
            $table->uuid('profile_id')->primary();
            $table->foreignUuid('user_id')->unique()->constrained('users', 'user_id')->cascadeOnDelete();
            $table->json('priority_tracks');
            $table->text('needs_description')->nullable();
            $table->json('skills_qualifications')->nullable();
            $table->string('location_area', 100)->nullable();
            $table->boolean('data_sharing_consent')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recovery_profiles');
    }
};