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
        Schema::create('tickets', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('id_vendedor');
            $table->unsignedInteger('id_cliente');
            $table->dateTime('fecha')->useCurrent();
            $table->foreign('id_vendedor', 'fk_tickets_vendedor')
                ->references('id')->on('vendedores')->restrictOnDelete();
            $table->foreign('id_cliente', 'fk_tickets_cliente')
                ->references('id')->on('clientes')->restrictOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
