<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LecturaSensor extends Model
{
    protected $table = 'lecturas_sensor';

    public $timestamps = false;

    protected $fillable = ['id_sensor', 'fecha_hora', 'valor'];

    protected function casts(): array
    {
        return [
            'fecha_hora' => 'datetime',
            'valor' => 'decimal:2',
        ];
    }

    public function sensor(): BelongsTo
    {
        return $this->belongsTo(Sensor::class, 'id_sensor');
    }
}