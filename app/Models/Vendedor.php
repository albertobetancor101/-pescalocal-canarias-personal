<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vendedor extends Model
{
    protected $table = 'vendedores';

    public $timestamps = false;

    protected $fillable = ['cif', 'nombre_comercial', 'direccion', 'codigo_postal', 'telefono'];

    // Pedidos que la pescadería hace a los productores
    public function pedidos(): HasMany
    {
        return $this->hasMany(Pedido::class, 'id_vendedor');
    }

    // Filas de la tabla tienda (almacén) de la pescadería
    public function tienda(): HasMany
    {
        return $this->hasMany(Tienda::class, 'id_vendedor');
    }

    // Productos que vende la pescadería, con su precio y stock en la tienda
    public function productos(): BelongsToMany
    {
        return $this->belongsToMany(Producto::class, 'tienda', 'id_vendedor', 'id_producto')
            ->withPivot('precio', 'stock');
    }

    // Tickets de venta emitidos por la pescadería
    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class, 'id_vendedor');
    }

    // Sensores de la cámara de frío
    public function sensores(): HasMany
    {
        return $this->hasMany(Sensor::class, 'id_vendedor');
    }
}