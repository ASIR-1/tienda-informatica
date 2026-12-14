@extends('tienda.plantilla')

@section('titulo', 'Editar artículo')

@section('contenido')
    <h2>Editar artículo #{{ $articulo->id }}</h2>

    @if($errors->any())
        <div class="error">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="/articulos/{{ $articulo->id }}">
        @csrf
        @method('PUT')

        <div class="campo">
            <label for="descripcion">Descripción:</label>
            <input type="text" name="descripcion" id="descripcion" value="{{ old('descripcion', $articulo->descripcion) }}">
        </div>

        <div class="campo">
            <label for="stock">Stock:</label>
            <input type="number" name="stock" id="stock" value="{{ old('stock', $articulo->stock) }}" min="0">
        </div>

        <div class="campo">
            <label for="categoria_id">Categoría:</label>
            <select name="categoria_id" id="categoria_id">
                @foreach($categorias as $cat)
                    <option value="{{ $cat->id }}" {{ old('categoria_id', $articulo->categoria_id) == $cat->id ? 'selected' : '' }}>
                        {{ $cat->codigo }} - {{ $cat->nombre }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit">Actualizar</button>
    </form>
@endsection
