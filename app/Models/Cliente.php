<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cliente extends Model
{
    protected $table = 'clientes';

    public $timestamps = false;

    protected $fillable = ['nombre', 'email', 'codigo_postal'];

    // Tickets de compra del cliente
    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class, 'id_cliente');
    }
}