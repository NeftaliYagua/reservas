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
        Schema::create('permissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->after('id')->constrained()->cascadeOnDelete();
            $table->string('resource')->after('user_id');
            $table->boolean('lista')->default(false)->after('resource');
            $table->boolean('masivo')->default(false)->after('lista');
            $table->boolean('crear')->default(false)->after('masivo');
            $table->boolean('leer')->default(false)->after('crear');
            $table->boolean('editar')->default(false)->after('leer');
            $table->boolean('eliminar')->default(false)->after('editar');
            $table->unique(['user_id', 'resource']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('permissions');
    }
};
