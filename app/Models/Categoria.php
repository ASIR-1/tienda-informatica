<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    protected $fillable = ['codigo', 'nombre'];

    // Una categoría tiene muchos artículos
    public function articulos()
    {
        return $this->hasMany(Articulo::class);
    }
}
