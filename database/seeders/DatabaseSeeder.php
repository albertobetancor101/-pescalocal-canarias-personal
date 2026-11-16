<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            ProductoresSeeder::class,
            VendedoresSeeder::class,
            ClientesSeeder::class,
            ProductosSeeder::class,
            PedidosSeeder::class,
            DetallePedidoSeeder::class,
            TiendaSeeder::class,
            TicketsSeeder::class,
            DetalleTicketSeeder::class,
            SensoresSeeder::class,
            LecturasSensorSeeder::class,
            UsersSeeder::class, // al final: necesita que ya existan productores, vendedores y clientes
        ]);
    }
}
