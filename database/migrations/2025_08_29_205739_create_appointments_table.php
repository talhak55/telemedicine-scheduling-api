<?php

use App\Models\Appointment;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('appointments', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('doctor_id')
                ->constrained('doctors')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
            $table->string('patient_name', 120);
            $table->string('patient_email', 191);
            $table->dateTime('date_time');
            $table->string('status', 20)->default(\App\Enums\AppointmentStatus::IN_PROGRESS);
            $table->timestamps();
            $table->unique(['doctor_id', 'date_time']);
            $table->index(['doctor_id', 'date_time']);
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
