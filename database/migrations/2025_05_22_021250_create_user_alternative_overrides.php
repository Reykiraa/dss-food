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
        Schema::create('user_alternative_overrides', function (Blueprint $table) {
            $table->foreignId('criteria_id')->constrained('criterias', 'id');
            $table->foreignId('alternative_id')->constrained('alternatives', 'id');
            $table->foreignId('user_id')->constrained('users', 'id');
            $table->float('value');
            $table->timestamps();
            
            $table->primary(['criteria_id', 'alternative_id', 'user_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_alternative_overrides');
    }
};
