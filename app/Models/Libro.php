<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Libro extends Model
{
    /** @use HasFactory<\Database\Factories\LibroFactory> */
    use HasFactory;

    //protected $table = 'libros';

    protected $fillable = [
        'autors_id',
        'titulo',
        'anio_publicacion',
    ];

    public function Autors() {
        return $this->belongsTo(Autor::class);
    }
}
