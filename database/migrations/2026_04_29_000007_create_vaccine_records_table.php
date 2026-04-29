<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vaccine_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bird_id')->nullable()->constrained('birds')->nullOnDelete();
            $table->foreignId('cage_id')->nullable()->constrained('cages')->nullOnDelete();
            $table->foreignId('recorded_by')->constrained('users')->cascadeOnDelete();
            $table->enum('type', ['vaksin', 'vitamin']);
            $table->string('vaccine_name', 100);
            $table->date('given_date');
            $table->date('next_schedule')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('bird_id');
            $table->index('cage_id');
            $table->index('recorded_by');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vaccine_records');
    }
};
