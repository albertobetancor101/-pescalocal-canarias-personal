<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Práctica 5: datos del pago con PayPal en cada ticket
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->string('estado', 20)->default('pagado');   // pagado / pendiente
            $table->string('metodo_pago', 20)->nullable();     // paypal (vacío en los tickets de tienda)
            $table->string('id_pago', 50)->nullable();         // id del cobro en PayPal
        });
    }

    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->dropColumn(['estado', 'metodo_pago', 'id_pago']);
        });
    }
};