<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tienda de Informática</title>
    <link rel="stylesheet" href="{{ asset('css/estilo.css') }}">
</head>
<body>
    <div class="contenedor">
        <h1>Tienda de Informática - Artículos</h1>

        <div class="menu">
            <a href="/">Artículos</a>
            <a href="/articulos/crear">Nuevo artículo</a>
            <a href="/categorias">Categorías</a>
        </div>

        @if(session('mensaje'))
            <div class="mensaje">{{ session('mensaje') }}</div>
        @endif

        <form class="filtro" method="GET" action="/">
            <label for="categoria_id">Filtrar por categoría:</label>
            <select name="categoria_id" id="categoria_id">
                <option value="">Todas</option>
                @foreach($categorias as $cat)
                    <option value="{{ $cat->id }}" {{ request('categoria_id') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->codigo }} - {{ $cat->nombre }}
                    </option>
                @endforeach
            </select>
            <button type="submit">Filtrar</button>
        </form>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Descripción</th>
                    <th>Stock</th>
                    <th>Categoría</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($articulos as $art)
                    <tr>
                        <td>{{ $art->id }}</td>
                        <td>{{ $art->descripcion }}</td>
                        <td>{{ $art->stock }}</td>
                        <td>{{ $art->categoria->nombre ?? 'Sin categoría' }}</td>
                        <td>
                            <a class="btn-editar" href="/articulos/{{ $art->id }}/editar">Editar</a>
                            <form class="inline" method="POST" action="/articulos/{{ $art->id }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-borrar" onclick="return confirm('¿Borrar este artículo?')">Borrar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">No hay artículos todavía.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>
