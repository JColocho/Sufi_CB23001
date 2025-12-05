<?php

namespace App\Livewire;

use App\Models\Libro;
use Livewire\Component;

class LibrosManager extends Component
{
    public $autorId = null;

    public $titulo = '';
    public $anio_publicacion= '';
    public $modoEditar = false;

    public function guardar(){
        if($this->modoEditar){
            $autorEditar = Libro::all()->find($this->autorId);
            $autorEditar->titulo = $this->titulo;
            $autorEditar->anio_publicacion	 = $this->anio_publicacion	;

            $autorEditar->update();
            $this->limpiar();
        }else{

        }
    }

    public function editar($id){
        $autor = Libro::all()->find($id);

        $this->autorId = $autor->id;
        $this->anio_publicacion	 = $autor->anio_publicacion	;
        $this->titulo = $autor->titulo;

        $this->modoEditar = true;
    }

    public function eliminar($id){
        Libro::destroy($id);
        $this->limpiar();
    }

    public function limpiar(){
        $this->autorId = null;

        $this->titulo = '';
        $this->anio_publicacion	 = '';
        $this->modoEditar = false;
    }


    public function render()
    {
        $libros = Libro::all();

        return view('livewire.libros-manager',compact('libros'));
    }
}
