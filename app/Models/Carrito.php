<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Carrito extends Model
{
    protected $table = 'carrito';

    protected $primaryKey = 'idcarrito';

    public $timestamps = false;

    protected $fillable = [
        'fk_idproducto',
        'fk_idusuario',
        'cantidad',
    ];
}
