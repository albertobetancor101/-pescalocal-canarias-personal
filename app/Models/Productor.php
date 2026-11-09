<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Productor extends Model
{
    protected $table = 'productores';

    public $timestamps = false;

    protected $fillable = ['cif', 'nombre', 'puerto', 'telefono'];

    // Un productor ofrece muchos productos
    public function productos(): HasMany
    {
        return $this->hasMany(Producto::class, 'id_productor');
    }

    // Un productor recibe muchos pedidos de las pescaderías
    public function pedidos(): HasMany
    {
        return $this->hasMany(Pedido::class, 'id_productor');
    }
}