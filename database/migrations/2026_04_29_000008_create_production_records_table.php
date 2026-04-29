<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('production_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cage_id')->constrained('cages')->cascadeOnDelete();
            $table->foreignId('recorded_by')->constrained('users')->cascadeOnDelete();
            $table->date('date');
            $table->integer('egg_count')->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['cage_id', 'date']);
            $table->index('cage_id');
            $table->index('recorded_by');
            $table->index('date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('production_records');
    }
};
