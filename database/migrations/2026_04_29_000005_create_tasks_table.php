<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('schedule_id')->constrained('schedules')->cascadeOnDelete();
            $table->foreignId('cage_id')->constrained('cages')->cascadeOnDelete();
            $table->foreignId('completed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('type', ['pakan', 'kebersihan', 'vaksin', 'vitamin']);
            $table->string('title', 150);
            $table->dateTime('scheduled_datetime');
            $table->enum('status', ['pending', 'selesai', 'terlambat'])->default('pending');
            $table->dateTime('completed_at')->nullable();
            $table->timestamps();

            $table->index('schedule_id');
            $table->index('cage_id');
            $table->index('completed_by');
            $table->index('status');
            $table->index('scheduled_datetime');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
