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
        Schema::create('lecturas_sensor', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('id_sensor');
            $table->dateTime('fecha_hora');
            $table->decimal('valor', 6, 2);
            $table->index(['id_sensor', 'fecha_hora'], 'idx_lecturas_sensor_fecha');
            $table->foreign('id_sensor', 'fk_lecturas_sensor')
                ->references('id')->on('sensores')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lecturas_sensor');
    }
};
