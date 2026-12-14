<?php

namespace App\Http\Controllers;

use App\Models\Articulo;
use App\Models\Categoria;
use Illuminate\Http\Request;

class TiendaController extends Controller
{
    public function inicio()
    {
        return view('tienda.inicio');
    }

    public function listado()
    {
        $articulos = Articulo::with('categoria')->get();
        $esFiltro = false;
        return view('tienda.listado', compact('articulos', 'esFiltro'));
    }

    public function filtrar(Request $request)
    {
        $categorias = Categoria::all();
        $esFiltro = true;

        if ($request->filled('categoria_id')) {
            $articulos = Articulo::with('categoria')
                ->where('categoria_id', $request->categoria_id)
                ->get();
        } else {
            $articulos = collect();
        }

        return view('tienda.listado', compact('articulos', 'categorias', 'esFiltro'));
    }

    public function gestionar()
    {
        $articulos = Articulo::with('categoria')->get();
        return view('tienda.gestionar', compact('articulos'));
    }

    public function crearArticulo()
    {
        $categorias = Categoria::all();
        return view('tienda.crear_articulo', compact('categorias'));
    }

    public function guardarArticulo(Request $request)
    {
        $request->validate([
            'descripcion' => 'required|string|max:255',
            'stock' => 'required|integer|min:0',
            'categoria_id' => 'required|exists:categorias,id',
        ]);

        Articulo::create([
            'descripcion' => $request->descripcion,
            'stock' => $request->stock,
            'categoria_id' => $request->categoria_id,
        ]);

        return redirect('/articulos')->with('mensaje', 'Artículo guardado');
    }

    public function editarArticulo($id)
    {
        $articulo = Articulo::findOrFail($id);
        $categorias = Categoria::all();
        return view('tienda.editar_articulo', compact('articulo', 'categorias'));
    }

    public function actualizarArticulo(Request $request, $id)
    {
        $request->validate([
            'descripcion' => 'required|string|max:255',
            'stock' => 'required|integer|min:0',
            'categoria_id' => 'required|exists:categorias,id',
        ]);

        $articulo = Articulo::findOrFail($id);
        $articulo->update([
            'descripcion' => $request->descripcion,
            'stock' => $request->stock,
            'categoria_id' => $request->categoria_id,
        ]);

        return redirect('/articulos/gestionar')->with('mensaje', 'Artículo actualizado');
    }

    public function borrarArticulo($id)
    {
        $articulo = Articulo::findOrFail($id);
        $articulo->delete();

        return redirect('/articulos/gestionar')->with('mensaje', 'Artículo borrado');
    }

    public function categorias()
    {
        $categorias = Categoria::withCount('articulos')->get();
        return view('tienda.categorias', compact('categorias'));
    }

    public function guardarCategoria(Request $request)
    {
        $request->validate([
            'codigo' => 'required|string|max:50',
            'nombre' => 'required|string|max:100',
        ]);

        Categoria::create([
            'codigo' => $request->codigo,
            'nombre' => $request->nombre,
        ]);

        return redirect('/categorias')->with('mensaje', 'Categoría creada');
    }

    public function borrarCategoria($id)
    {
        $categoria = Categoria::findOrFail($id);
        $categoria->delete();

        return redirect('/categorias')->with('mensaje', 'Categoría borrada');
    }
}
