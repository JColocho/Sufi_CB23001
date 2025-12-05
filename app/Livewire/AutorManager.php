<?php

namespace App\Livewire;

use App\Models\Autor;
use Livewire\Component;

class AutorManager extends Component
{
    
    public $autorId = null;

    public $nombre = '';
    public $nacionalidad = '';
    public $modoEditar = false;

    public function guardar(){
        if($this->modoEditar){
            $autorEditar = Autor::all()->find($this->autorId);
            $autorEditar->nombre = $this->nombre;
            $autorEditar->nacionalidad = $this->nacionalidad;

            $autorEditar->update();
            $this->limpiar();
        }else{

        }
    }

    public function editar($id){
        $autor = Autor::all()->find($id);

        $this->autorId = $autor->id;
        $this->nacionalidad = $autor->nacionalidad;
        $this->nombre = $autor->nombre;

        $this->modoEditar = true;
    }

    public function eliminar($id){
        Autor::destroy($id);
        $this->limpiar();
    }

    public function limpiar(){
        $this->autorId = null;

        $this->nombre = '';
        $this->nacionalidad = '';
        $this->modoEditar = false;
    }

    public function render()
    {
        $autores = Autor::all();

        return view('livewire.autor-manager', compact('autores'));
    }
}
