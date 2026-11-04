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
        Schema::create('sensores', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('id_vendedor');
            $table->string('serie', 50)->unique('uq_sensores_serie');
            $table->string('tipo', 30)->default('temperatura');
            $table->enum('periodicidad', ['minuto', 'hora', 'dia'])->default('minuto');
            $table->decimal('limite_max', 4, 1)->default(4.0);
            $table->foreign('id_vendedor', 'fk_sensores_vendedor')
                ->references('id')->on('vendedores')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sensores');
    }
};
