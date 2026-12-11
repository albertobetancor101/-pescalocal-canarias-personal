<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Práctica 6: mensajes de los muros (uno para vendedores y otro para el resto de usuarios)
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mensajes', function (Blueprint $table) {
            $table->id();
            $table->string('titulo', 64);
            $table->string('cuerpo', 255);
            $table->foreignId('user_id')->constrained('users');
            $table->string('muro', 20);                 // vendedores / usuarios
            $table->dateTime('fecha')->useCurrent();    // fecha de publicación
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mensajes');
    }
};