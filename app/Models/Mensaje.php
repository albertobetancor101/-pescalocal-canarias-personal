<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Práctica 6: mensaje publicado en un muro
class Mensaje extends Model
{
    protected $table = 'mensajes';

    public $timestamps = false;

    protected $fillable = ['titulo', 'cuerpo', 'user_id', 'muro', 'fecha'];

    protected function casts(): array
    {
        return [
            'fecha' => 'datetime',
        ];
    }

    // Usuario que ha publicado el mensaje
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}