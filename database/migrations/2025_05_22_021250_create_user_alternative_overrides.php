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
            $table->foreignId('criteria_code')->constrained('criterias', 'code');
            $table->foreignId('alternative_code')->constrained('alternatives', 'code');
            $table->foreignId('user_id')->constrained('users', 'id');
            $table->float('value');
            $table->timestamps();
            
            $table->primary(['criteria_code', 'alternative_code', 'user_id']);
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
