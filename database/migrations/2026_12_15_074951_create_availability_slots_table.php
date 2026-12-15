<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('availability_slots', function (Blueprint $table) {
            $table->uuid('slot_id')->primary();
            $table->foreignUuid('specialist_id')->constrained('specialist_profiles', 'specialist_id')->cascadeOnDelete();
            $table->string('day_of_week', 20)->nullable();
            $table->date('slot_date');
            $table->time('start_time');
            $table->time('end_time');
            $table->enum('session_mode', ['online', 'phone', 'in_person']);
            $table->boolean('is_booked')->default(false);
            $table->timestamps();

            $table->index(['specialist_id', 'slot_date', 'is_booked'], 'idx_slots_spec_date_booked');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('availability_slots');
    }
};