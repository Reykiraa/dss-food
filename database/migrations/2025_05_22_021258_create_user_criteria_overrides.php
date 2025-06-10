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
        Schema::create('user_criteria_overrides', function (Blueprint $table) {
            $table->foreignId('criteria_code')->constrained('criterias', 'code');
            $table->foreignId('user_id')->constrained('users', 'id');
            $table->float('weight');
            $table->timestamps();
            
            $table->primary(['criteria_code','user_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_criteria_overrides');
    }
};
