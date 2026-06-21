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
    Schema::create('mascotas', function (Blueprint $table) {
        $table->id();
        $table->string('nombre_mascota');
        $table->integer('edad');
        $table->unsignedBigInteger('id_especie'); // Conector con la tabla especies
        $table->timestamps();

        // Esto une físicamente ambas tablas de forma estricta
        $table->foreign('id_especie')->references('id')->on('especies')->onDelete('cascade');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mascotas');
    }
};
