<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alternatives_evaluations', function (Blueprint $table) {
            $table->id();
            // Foreign key ke tabel alternatives
            $table->foreignId('alternative_id')
                  ->constrained('alternatives')
                  ->onDelete('cascade');

            // Foreign key ke tabel criteria
            $table->foreignId('criteria_id')
                  ->constrained('criteria')
                  ->onDelete('cascade');
            $table->double('value');
            $table->timestamps();
            
            $table->unique(['alternative_id', 'criteria_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alternatives_evaluations');
    }
};