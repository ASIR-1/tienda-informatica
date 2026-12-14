@extends('tienda.plantilla')

@section('contenido')
    <div class="panel">
        <h2>¡Hola! Soy César</h2>
        <p>Este es mi trabajo de la tienda de informática hecho con Laravel. Arriba en el menú puedes ver todo lo que hace la página: añadir artículos, ver el listado, buscar por categorías y modificar o borrar el stock.</p>
    </div>

    <div class="panel">
        <h2>¿Cómo está hecha la app?</h2>
        <p>Está organizada por partes: la base de datos para guardar todo bien relacionado (si borras una categoría se borran sus artículos), el controlador para gestionar los datos y las validaciones, y las vistas con las plantillas para que se vea todo claro.</p>
        <div style="margin-top: 1rem;">
            <a href="{{ url('/articulos') }}" class="btn">Entrar al catálogo</a>
        </div>
    </div>
@endsection
