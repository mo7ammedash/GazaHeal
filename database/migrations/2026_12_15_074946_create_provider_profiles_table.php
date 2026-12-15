<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('provider_profiles', function (Blueprint $table) {
            $table->uuid('provider_id')->primary();
            $table->foreignUuid('user_id')->unique()->constrained('users', 'user_id')->cascadeOnDelete();
            $table->string('entity_name', 150);
            $table->enum('entity_type', ['company', 'ngo', 'local_initiative']);
            $table->string('registration_doc_url', 255);
            $table->enum('verification_status', ['pending', 'verified', 'rejected'])->default('pending');
            $table->foreignUuid('verified_by')->nullable()->constrained('users', 'user_id')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('provider_profiles');
    }
};