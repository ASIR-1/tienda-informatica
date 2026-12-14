<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>@yield('titulo', 'Tienda de Informática')</title>
    <link rel="stylesheet" href="{{ asset('css/estilo.css') }}">
</head>
<body>
    <div class="contenedor">
        <header>
            <h1>Tienda de Informática</h1>
            <nav class="menu">
                <a href="/">Inicio</a>
                <a href="/articulos/crear">Entrada de datos</a>
                <a href="/articulos">Listado general</a>
                <a href="/articulos/filtrar">Listado filtrado</a>
                <a href="/articulos/gestionar">Modificar / Borrar</a>
                <a href="/categorias">Categorías</a>
            </nav>
        </header>

        <main>
            @if(session('mensaje'))
                <div class="mensaje">{{ session('mensaje') }}</div>
            @endif

            @yield('contenido')
        </main>

       <footer style="margin-top: 30px; padding-top: 12px; border-top: 1px solid #e5e7eb; font-size: 13px; color: #555;">
            Carlos César Romero Núñez — Trabajo de Laravel
        </footer>
    </div>
</body>
</html>
