<?php

namespace App\Entidades\Sistema;

use Illuminate\Database\Eloquent\Model;

class Nosotros extends Model
{
    protected $table = 'nosotros';

    protected $fillable = [
        'titulo', 'descripcion', 'icono', 'imagen', 'tipo', 'orden',
    ];

    // Scopes empresariales
    public function scopeVision($query)
    {
        return $query->where('tipo', 'vision');
    }

    public function scopeMision($query)
    {
        return $query->where('tipo', 'mision');
    }
}
