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
            $table->foreignId('alternative_code')
                  ->constrained('alternatives', 'code')
                  ->onDelete('cascade');

            // Foreign key ke tabel criteria
            $table->foreignId('criteria_code')
                  ->constrained('criterias', 'code')
                  ->onDelete('cascade');
            $table->double('value');
            $table->timestamps();
            
            $table->unique(['alternative_code', 'criteria_code']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alternatives_evaluations');
    }
};