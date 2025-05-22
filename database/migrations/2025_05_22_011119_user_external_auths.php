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
        Schema::create("user_external_auths", function (Blueprint $table) {
            $table->string('provider');
            $table->string('provider_account_id');
            $table->foreignId('user_id');

            $table->primary(['user_id','provider']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
