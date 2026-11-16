<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Añade a users el rol y el enlace con la entidad de ese rol (solo uno de los tres ids se rellena)
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('rol', ['productor', 'pescaderia', 'cliente'])->after('password');
            $table->unsignedInteger('id_productor')->nullable()->after('rol');
            $table->unsignedInteger('id_vendedor')->nullable()->after('id_productor');
            $table->unsignedInteger('id_cliente')->nullable()->after('id_vendedor');

            $table->foreign('id_productor', 'fk_users_productor')
                ->references('id')->on('productores')->restrictOnDelete();
            $table->foreign('id_vendedor', 'fk_users_vendedor')
                ->references('id')->on('vendedores')->restrictOnDelete();
            $table->foreign('id_cliente', 'fk_users_cliente')
                ->references('id')->on('clientes')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign('fk_users_productor');
            $table->dropForeign('fk_users_vendedor');
            $table->dropForeign('fk_users_cliente');
            $table->dropColumn(['rol', 'id_productor', 'id_vendedor', 'id_cliente']);
        });
    }
};
