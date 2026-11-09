<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Producto extends Model
{
    protected $table = 'productos';

    public $timestamps = false;

    protected $fillable = ['nombre', 'descripcion', 'id_productor', 'precio', 'stock'];

    protected function casts(): array
    {
        return [
            'precio' => 'decimal:2',
            'stock' => 'decimal:2',
        ];
    }

    // Productor que ofrece el producto
    public function productor(): BelongsTo
    {
        return $this->belongsTo(Productor::class, 'id_productor');
    }

    // Pescaderías que tienen el producto en su tienda
    public function vendedores(): BelongsToMany
    {
        return $this->belongsToMany(Vendedor::class, 'tienda', 'id_producto', 'id_vendedor')
            ->withPivot('precio', 'stock');
    }

    // Líneas de pedido en las que aparece
    public function detallesPedido(): HasMany
    {
        return $this->hasMany(DetallePedido::class, 'id_producto');
    }

    // Líneas de ticket en las que aparece
    public function detallesTicket(): HasMany
    {
        return $this->hasMany(DetalleTicket::class, 'id_producto');
    }
}