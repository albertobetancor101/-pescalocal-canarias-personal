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
        Schema::create('vendedores', function (Blueprint $table) {
            $table->increments('id');
            $table->string('cif', 12)->unique('uq_vendedores_cif');
            $table->string('nombre_comercial', 150);
            $table->string('direccion', 255)->nullable();
            $table->string('codigo_postal', 5);
            $table->string('telefono', 20)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vendedores');
    }
};
