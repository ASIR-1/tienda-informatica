@extends('tienda.plantilla')

@section('titulo', 'Categorías')

@section('contenido')
    <h2>Categorías</h2>

    @if($errors->any())
        <div class="error">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <h3>Nueva categoría</h3>
    <form method="POST" action="/categorias">
        @csrf
        <div class="campo">
            <label for="codigo">Código:</label>
            <input type="text" name="codigo" id="codigo" value="{{ old('codigo') }}">
        </div>
        <div class="campo">
            <label for="nombre">Nombre:</label>
            <input type="text" name="nombre" id="nombre" value="{{ old('nombre') }}">
        </div>
        <button type="submit">Añadir categoría</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Código</th>
                <th>Nombre</th>
                <th>Nº artículos</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($categorias as $cat)
                <tr>
                    <td>{{ $cat->id }}</td>
                    <td>{{ $cat->codigo }}</td>
                    <td>{{ $cat->nombre }}</td>
                    <td>{{ $cat->articulos_count }}</td>
                    <td>
                        <form class="inline" method="POST" action="/categorias/{{ $cat->id }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-borrar" onclick="return confirm('¿Borrar esta categoría y sus artículos?')">Borrar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">No hay categorías creadas.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
