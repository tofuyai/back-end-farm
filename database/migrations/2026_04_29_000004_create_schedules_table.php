<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cage_id')->constrained('cages')->cascadeOnDelete();
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->enum('type', ['pakan', 'kebersihan', 'vaksin', 'vitamin']);
            $table->string('title', 150);
            $table->time('scheduled_time');
            $table->enum('repeat_type', ['daily', 'weekly', 'once']);
            $table->date('scheduled_date')->nullable();
            $table->tinyInteger('day_of_week')->nullable()->comment('0=Senin,6=Minggu');
            $table->boolean('is_active')->default(true);
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('cage_id');
            $table->index('created_by');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('schedules');
    }
};
