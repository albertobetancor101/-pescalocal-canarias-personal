<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('detalle_pedido', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('id_pedido');
            $table->unsignedInteger('id_producto');
            $table->decimal('cantidad', 10, 2);
            $table->decimal('precio_unitario', 8, 2);
            $table->unique(['id_pedido', 'id_producto'], 'uq_detalle_pedido');
            $table->foreign('id_pedido', 'fk_detalle_pedido_pedido')
                ->references('id')->on('pedidos')->cascadeOnDelete();
            $table->foreign('id_producto', 'fk_detalle_pedido_producto')
                ->references('id')->on('productos')->restrictOnDelete();
        });

        DB::statement('ALTER TABLE detalle_pedido ADD CONSTRAINT chk_detalle_pedido_cantidad CHECK (cantidad > 0)');
        DB::statement('ALTER TABLE detalle_pedido ADD CONSTRAINT chk_detalle_pedido_precio CHECK (precio_unitario > 0)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detalle_pedido');
    }
};
