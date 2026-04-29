<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('birds', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cage_id')->constrained('cages')->cascadeOnDelete();
            $table->foreignId('bird_type_id')->constrained('bird_types')->cascadeOnDelete();
            $table->string('code', 50)->unique();
            $table->date('birth_date')->nullable();
            $table->enum('gender', ['jantan', 'betina', 'unknown'])->default('unknown');
            $table->enum('health_status', ['sehat', 'sakit', 'perawatan', 'mati'])->default('sehat');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('cage_id');
            $table->index('bird_type_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('birds');
    }
};
