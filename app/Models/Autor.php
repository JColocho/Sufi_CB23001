<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Autor extends Model
{
    /** @use HasFactory<\Database\Factories\AutorFactory> */
    use HasFactory;

    //protected $table = 'autors';
    
    protected $fillable = [
        'nombre',
        'nacionalidad',
    ];

    public function libro() {
        return $this->hasMany(Libro::class);
    }
}
