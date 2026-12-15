<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('specialist_profiles', function (Blueprint $table) {
            $table->uuid('specialist_id')->primary();
            $table->foreignUuid('user_id')->unique()->constrained('users', 'user_id')->cascadeOnDelete();
            $table->enum('specialty_type', ['psychological', 'social', 'career']);
            $table->string('license_number', 80)->nullable();
            $table->string('credentials_doc_url', 255);
            $table->text('bio')->nullable();
            $table->enum('verification_status', ['pending', 'verified', 'rejected'])->default('pending');
            $table->foreignUuid('verified_by')->nullable()->constrained('users', 'user_id')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('specialist_profiles');
    }
};