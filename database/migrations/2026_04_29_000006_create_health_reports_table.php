<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('health_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bird_id')->constrained('birds')->cascadeOnDelete();
            $table->foreignId('cage_id')->constrained('cages')->cascadeOnDelete();
            $table->foreignId('reported_by')->constrained('users')->cascadeOnDelete();
            $table->enum('condition', ['sakit', 'cedera', 'mati']);
            $table->text('notes')->nullable();
            $table->enum('status', ['pending', 'ditangani'])->default('pending');
            $table->timestamps();

            $table->index('bird_id');
            $table->index('cage_id');
            $table->index('reported_by');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('health_reports');
    }
};
