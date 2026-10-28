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
        Schema::create('productores', function (Blueprint $table) {
            $table->increments('id');
            $table->string('cif', 12)->unique('uq_productores_cif');
            $table->string('nombre', 150);
            $table->string('puerto', 100)->nullable();
            $table->string('telefono', 20)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('productores');
    }
};
