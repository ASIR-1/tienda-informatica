@extends('tienda.plantilla')

@section('titulo', 'Entrada de datos - Nuevo artículo')

@section('contenido')
    <h2>Entrada de datos: nuevo artículo</h2>

    @if($errors->any())
        <div class="error">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="/articulos">
        @csrf

        <div class="campo">
            <label for="descripcion">Descripción:</label>
            <input type="text" name="descripcion" id="descripcion" value="{{ old('descripcion') }}">
        </div>

        <div class="campo">
            <label for="stock">Stock:</label>
            <input type="number" name="stock" id="stock" value="{{ old('stock', 0) }}" min="0">
        </div>

        <div class="campo">
            <label for="categoria_id">Categoría:</label>
            <select name="categoria_id" id="categoria_id">
                <option value="">-- Elige una categoría --</option>
                @foreach($categorias as $cat)
                    <option value="{{ $cat->id }}" {{ old('categoria_id') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->codigo }} - {{ $cat->nombre }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit">Guardar</button>
    </form>
@endsection
