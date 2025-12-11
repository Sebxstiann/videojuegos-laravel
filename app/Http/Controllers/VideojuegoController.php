<?php

namespace App\Http\Controllers;

use App\Models\Videojuego;
use App\Models\Categoria;
use App\Models\Plataforma;
use Illuminate\Http\Request;

class VideojuegoController extends Controller
{
    public function index()
    {
        $videojuegos = Videojuego::with(['categoria', 'plataforma'])->get();
        return view('videojuegos.index', compact('videojuegos'));
    }

    public function create()
    {
        $categorias = Categoria::all();
        $plataformas = Plataforma::all();
        return view('videojuegos.create', compact('categorias', 'plataformas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required',
            'precio' => 'required|numeric',
            'categoria_id' => 'required',
            'plataforma_id' => 'required'
        ]);

        Videojuego::create($request->all());

        return redirect()->route('videojuegos.index')->with('success', 'Videojuego creado correctamente.');
    }

    public function edit($id)
    {
        $videojuego = Videojuego::findOrFail($id);
        $categorias = Categoria::all();
        $plataformas = Plataforma::all();

        return view('videojuegos.edit', compact('videojuego', 'categorias', 'plataformas'));
    }

    public function update(Request $request, $id)
    {
        $videojuego = Videojuego::findOrFail($id);

        $request->validate([
            'titulo' => 'required',
            'precio' => 'required|numeric',
            'categoria_id' => 'required',
            'plataforma_id' => 'required'
        ]);

        $videojuego->update($request->all());

        return redirect()->route('videojuegos.index')->with('success', 'Videojuego actualizado correctamente.');
    }

    public function destroy($id)
    {
        Videojuego::destroy($id);
        return redirect()->route('videojuegos.index')->with('success', 'Videojuego eliminado.');
    }
}
