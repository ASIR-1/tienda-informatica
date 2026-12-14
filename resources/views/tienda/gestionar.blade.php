@extends('tienda.plantilla')

@section('titulo', 'Modificar o borrar artículo')

@section('contenido')
    <h2>Modificar o borrar artículo</h2>

    @if($articulos->isEmpty())
        <p>No hay artículos creados todavía.</p>
    @else
        <div class="campo">
            <label for="articulo_select">Selecciona un artículo:</label>
            <select id="articulo_select" onchange="actualizarAcciones()">
                @foreach($articulos as $art)
                    <option value="{{ $art->id }}">
                        #{{ $art->id }} - {{ $art->descripcion }} ({{ $art->categoria->nombre ?? 'Sin categoría' }})
                    </option>
                @endforeach
            </select>
        </div>

        <div style="margin-top: 15px;">
            <a id="btn_editar_sel" class="btn-editar" href="/articulos/{{ $articulos->first()->id }}/editar">Modificar artículo</a>

            <form id="form_borrar_sel" class="inline" method="POST" action="/articulos/{{ $articulos->first()->id }}">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-borrar" onclick="return confirm('¿Borrar el artículo seleccionado?')">Borrar artículo</button>
            </form>
        </div>

        <script>
            function actualizarAcciones() {
                var id = document.getElementById('articulo_select').value;
                document.getElementById('btn_editar_sel').href = '/articulos/' + id + '/editar';
                document.getElementById('form_borrar_sel').action = '/articulos/' + id;
            }
        </script>
    @endif
@endsection
