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
        Schema::create('alternative_evaluations', function (Blueprint $table) {
            $table->foreignId('criteria_id')->constrained('criterias', 'id');
            $table->foreignId('alternative_id')->constrained('alternatives', 'id');
            $table->float('value');
            $table->primary(['criteria_id', 'alternative_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alternative_evaluations');
    }
};
