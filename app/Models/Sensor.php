<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sensor extends Model
{
    protected $table = 'sensores';

    public $timestamps = false;

    protected $fillable = ['id_vendedor', 'serie', 'tipo', 'periodicidad', 'limite_max'];

    protected function casts(): array
    {
        return [
            'limite_max' => 'decimal:1',
        ];
    }

    // Pescadería en cuya cámara de frío está el sensor
    public function vendedor(): BelongsTo
    {
        return $this->belongsTo(Vendedor::class, 'id_vendedor');
    }

    // Lecturas registradas por el sensor
    public function lecturas(): HasMany
    {
        return $this->hasMany(LecturaSensor::class, 'id_sensor');
    }
}