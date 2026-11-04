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
        Schema::create('pedidos', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('id_productor');
            $table->unsignedInteger('id_vendedor');
            $table->string('numero_factura', 20)->unique('uq_pedidos_factura');
            $table->date('fecha');
            $table->foreign('id_productor', 'fk_pedidos_productor')
                ->references('id')->on('productores')->restrictOnDelete();
            $table->foreign('id_vendedor', 'fk_pedidos_vendedor')
                ->references('id')->on('vendedores')->restrictOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pedidos');
    }
};
