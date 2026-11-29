<?php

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
        Schema::create('class_schedules', function (Blueprint $table) {
            $table->id();
            $table->string('day_of_week'); // Senin, Selasa, Rabu, Kamis, Jumat, Sabtu
            $table->time('start_time');
            $table->time('end_time');
            $table->string('room_name');
            $table->string('class_name');
            $table->string('subject_name');
            $table->string('lecturer_name');
            $table->string('lecturer_status')->default('present'); // present, absent, rescheduled
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('class_schedules');
    }
};
