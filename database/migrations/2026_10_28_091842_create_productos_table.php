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
        Schema::create('productos', function (Blueprint $table) {
            $table->increments('id');
            $table->string('nombre', 100);
            $table->string('descripcion', 255)->nullable();
            $table->unsignedInteger('id_productor');
            $table->decimal('precio', 8, 2);
            $table->decimal('stock', 10, 2)->default(0);
            $table->unique(['id_productor', 'nombre'], 'uq_productos_productor_nombre');
            $table->foreign('id_productor', 'fk_productos_productor')
                ->references('id')->on('productores')->restrictOnDelete();
        });

        DB::statement('ALTER TABLE productos ADD CONSTRAINT chk_productos_precio CHECK (precio > 0)');
        DB::statement('ALTER TABLE productos ADD CONSTRAINT chk_productos_stock CHECK (stock >= 0)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('productos');
    }
};
