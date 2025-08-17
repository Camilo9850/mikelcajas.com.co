<?php

namespace App\Entidades;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $table = 'posts';

    protected $fillable = [
        'titulo', 'contenido', 'imagen', 'idusuario',
    ];

    public function usuario()
    {
        return $this->belongsTo(User::class, 'idusuario', 'id');
    }
}
