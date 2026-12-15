<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('resources_directory', function (Blueprint $table) {
            $table->uuid('resource_id')->primary();
            $table->foreignUuid('author_id')->constrained('users', 'user_id')->cascadeOnDelete();
            $table->string('title', 200);
            $table->enum('track_category', ['psych', 'career', 'living_shelter']);
            $table->enum('content_type', ['article', 'guide', 'local_service']);
            $table->string('contact_info', 255)->nullable();
            $table->text('content_body');
            $table->boolean('is_approved')->default(false);

            $table->index(['track_category', 'is_approved'], 'idx_res_track_approved');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('resources_directory');
    }
};