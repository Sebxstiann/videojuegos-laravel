<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Videojuego extends Model
{
    use HasFactory;

    protected $fillable = [
        'titulo',
        'descripcion',
        'precio',
        'fecha_lanzamiento',
        'categoria_id',
        'plataforma_id'
    ];

    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }

    public function plataforma()
    {
        return $this->belongsTo(Plataforma::class);
    }
}
