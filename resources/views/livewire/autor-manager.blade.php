<div>
    <div style="display: flex; align-items:center;  gap:50px">
        <div>
            <h1 style="margin-bottom: 20px; margin: auto">
                Crear Autor
            </h1>
            <div>
                <label for="nombre">Nombre</label>
                <br>
                <input type="text" name="nombre" wire:model="nombre">
            </div>
            <div>
                <label for="nacionalidad">Nacionalidad</label>
                <br>
                <input type="text" name="nacionalidad" wire:model="nacionalidad">
            </div>
            <button type="submit" wire:click="guardar()">
                Agregar
            </button>
            <button wire:click="limpiar()">
                Limpiar
            </button>
        </div>

        <div>
            <table>
                <thead>
                    <th>Nombre</th>
                    <th>Nacionalidad</th>
                    <th>Accion</th>
                </thead>
                <tbody>
                    @foreach ($autores as $autor)
                        <tr>
                            <td>{{ $autor->nombre }}</td>
                            <td>{{ $autor->nacionalidad }}</td>
                            <td><input type="submit" value="Actualizar" wire:click= "editar({{$autor->id}})"></td>
                            <td><input type="submit" value="Eliminar" wire:click= "eliminar({{$autor->id}})"></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
