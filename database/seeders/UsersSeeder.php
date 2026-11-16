<?php

namespace Database\Seeders;

use App\Models\Cliente;
use App\Models\Productor;
use App\Models\User;
use App\Models\Vendedor;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsersSeeder extends Seeder
{
    // Crea un usuario por cada productor, pescadería y cliente (contraseña: password)
    public function run(): void
    {
        // Parte del email de cada entidad, según su id
        $productores = [1 => 'arguineguin', 2 => 'mogan', 3 => 'arinaga'];
        $vendedores = [1 => 'lalisa', 2 => 'elmuelle', 3 => 'teldefresco'];
        $clientes = [1 => 'laura', 2 => 'carlos', 3 => 'marta', 4 => 'javier'];

        foreach (Productor::all() as $productor) {
            User::create([
                'name' => $productor->nombre,
                'email' => $productores[$productor->id].'@pescalocal.test',
                'password' => Hash::make('password'),
                'rol' => 'productor',
                'id_productor' => $productor->id,
            ]);
        }

        foreach (Vendedor::all() as $vendedor) {
            User::create([
                'name' => $vendedor->nombre_comercial,
                'email' => $vendedores[$vendedor->id].'@pescalocal.test',
                'password' => Hash::make('password'),
                'rol' => 'pescaderia',
                'id_vendedor' => $vendedor->id,
            ]);
        }

        foreach (Cliente::all() as $cliente) {
            User::create([
                'name' => $cliente->nombre,
                'email' => $clientes[$cliente->id].'@pescalocal.test',
                'password' => Hash::make('password'),
                'rol' => 'cliente',
                'id_cliente' => $cliente->id,
            ]);
        }
    }
}
