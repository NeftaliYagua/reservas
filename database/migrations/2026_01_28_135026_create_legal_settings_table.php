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
        Schema::create('legal_settings', function (Blueprint $table) {
            $table->id();
            $table->string('business_name');
            $table->string('trade_registry')->nullable();
            $table->text('legal_address');
            $table->string('phone');
            $table->string('email');
            $table->string('tax_id')->nullable();
            $table->json('additional_info')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('legal_settings');
    }
};
