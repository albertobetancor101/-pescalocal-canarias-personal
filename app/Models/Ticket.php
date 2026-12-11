<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ticket extends Model
{
    protected $table = 'tickets';

    public $timestamps = false;

    protected $fillable = ['id_vendedor', 'id_cliente', 'fecha', 'estado', 'metodo_pago', 'id_pago'];

    protected function casts(): array
    {
        return [
            'fecha' => 'datetime',
        ];
    }

    // Pescadería que emite el ticket
    public function vendedor(): BelongsTo
    {
        return $this->belongsTo(Vendedor::class, 'id_vendedor');
    }

    // Cliente que compra
    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class, 'id_cliente');
    }

    // Líneas del ticket
    public function detalles(): HasMany
    {
        return $this->hasMany(DetalleTicket::class, 'id_ticket');
    }

    // Productos del ticket, con la cantidad y el precio de cada línea
    public function productos(): BelongsToMany
    {
        return $this->belongsToMany(Producto::class, 'detalle_ticket', 'id_ticket', 'id_producto')
            ->withPivot('cantidad', 'precio_unitario');
    }

    // Importe total del ticket
    public function total(): float
    {
        return $this->detalles->sum(fn ($linea) => $linea->cantidad * $linea->precio_unitario);
    }
}