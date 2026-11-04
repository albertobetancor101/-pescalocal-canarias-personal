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
        Schema::create('tienda', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('id_vendedor');
            $table->unsignedInteger('id_producto');
            $table->decimal('precio', 8, 2);
            $table->decimal('stock', 10, 2)->default(0);
            $table->unique(['id_vendedor', 'id_producto'], 'uq_tienda');
            $table->foreign('id_vendedor', 'fk_tienda_vendedor')
                ->references('id')->on('vendedores')->cascadeOnDelete();
            $table->foreign('id_producto', 'fk_tienda_producto')
                ->references('id')->on('productos')->restrictOnDelete();
        });

        DB::statement('ALTER TABLE tienda ADD CONSTRAINT chk_tienda_precio CHECK (precio > 0)');
        DB::statement('ALTER TABLE tienda ADD CONSTRAINT chk_tienda_stock CHECK (stock >= 0)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tienda');
    }
};
