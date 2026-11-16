<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'rol', 'id_productor', 'id_vendedor', 'id_cliente'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Productor al que está enlazado el usuario (solo si su rol es productor)
    public function productor(): BelongsTo
    {
        return $this->belongsTo(Productor::class, 'id_productor');
    }

    // Pescadería a la que está enlazado el usuario (solo si su rol es pescaderia)
    public function vendedor(): BelongsTo
    {
        return $this->belongsTo(Vendedor::class, 'id_vendedor');
    }

    // Cliente al que está enlazado el usuario (solo si su rol es cliente)
    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class, 'id_cliente');
    }

    // Nombre de la ruta del panel de inicio de cada rol (se usa tras el login y el registro)
    public function rutaPanel(): string
    {
        return match ($this->rol) {
            'productor' => 'facturas.index',
            'pescaderia' => 'ventas.index',
            default => 'compras.index',
        };
    }
}
