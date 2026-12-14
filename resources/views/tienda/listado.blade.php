@extends('tienda.plantilla')

@section('titulo', $esFiltro ?? false ? 'Listado filtrado' : 'Listado general')

@section('contenido')
    <h2>{{ ($esFiltro ?? false) ? 'Listado filtrado de artículos' : 'Listado general de artículos' }}</h2>

    @if($esFiltro ?? false)
        <form class="filtro" method="GET" action="/articulos/filtrar">
            <label for="categoria_id">Elige una categoría:</label>
            <select name="categoria_id" id="categoria_id">
                <option value="">-- Selecciona una categoría --</option>
                @foreach($categorias as $cat)
                    <option value="{{ $cat->id }}" {{ request('categoria_id') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->codigo }} - {{ $cat->nombre }}
                    </option>
                @endforeach
            </select>
            <button type="submit">Filtrar</button>
        </form>
    @endif

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Descripción</th>
                <th>Stock</th>
                <th>Categoría</th>
            </tr>
        </thead>
        <tbody>
            @forelse($articulos as $art)
                <tr>
                    <td>{{ $art->id }}</td>
                    <td>{{ $art->descripcion }}</td>
                    <td>{{ $art->stock }}</td>
                    <td>{{ $art->categoria->nombre ?? 'Sin categoría' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">No hay artículos para mostrar.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
