<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pedido extends Model
{
    protected $table = 'pedidos';

    public $timestamps = false;

    protected $fillable = ['id_productor', 'id_vendedor', 'numero_factura', 'fecha'];

    protected function casts(): array
    {
        return [
            'fecha' => 'date',
        ];
    }

    // Productor al que se hace el pedido
    public function productor(): BelongsTo
    {
        return $this->belongsTo(Productor::class, 'id_productor');
    }

    // Pescadería que hace el pedido
    public function vendedor(): BelongsTo
    {
        return $this->belongsTo(Vendedor::class, 'id_vendedor');
    }

    // Líneas del pedido
    public function detalles(): HasMany
    {
        return $this->hasMany(DetallePedido::class, 'id_pedido');
    }

    // Productos del pedido, con la cantidad y el precio de cada línea
    public function productos(): BelongsToMany
    {
        return $this->belongsToMany(Producto::class, 'detalle_pedido', 'id_pedido', 'id_producto')
            ->withPivot('cantidad', 'precio_unitario');
    }

    // Importe total del pedido
    public function total(): float
    {
        return $this->detalles->sum(fn ($linea) => $linea->cantidad * $linea->precio_unitario);
    }
}