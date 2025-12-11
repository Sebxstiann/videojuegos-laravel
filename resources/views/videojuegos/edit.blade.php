@extends('layout')

@section('content')

<h1 class="mb-4">Editar Videojuego</h1>

<form action="{{ route('videojuegos.update', $videojuego->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Título</label>
        <input type="text" name="titulo" class="form-control" value="{{ $videojuego->titulo }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Descripción</label>
        <textarea name="descripcion" class="form-control">{{ $videojuego->descripcion }}</textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Precio</label>
        <input type="number" name="precio" step="0.01" class="form-control" value="{{ $videojuego->precio }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Fecha de lanzamiento</label>
        <input type="date" name="fecha_lanzamiento" class="form-control" value="{{ $videojuego->fecha_lanzamiento }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Categoría</label>
        <select name="categoria_id" class="form-control">
            @foreach($categorias as $categoria)
                <option value="{{ $categoria->id }}" {{ $videojuego->categoria_id == $categoria->id ? 'selected' : '' }}>
                    {{ $categoria->nombre }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Plataforma</label>
        <select name="plataforma_id" class="form-control">
            @foreach($plataformas as $plataforma)
                <option value="{{ $plataforma->id }}" {{ $videojuego->plataforma_id == $plataforma->id ? 'selected' : '' }}>
                    {{ $plataforma->nombre }}
                </option>
            @endforeach
        </select>
    </div>

    <button class="btn btn-primary">Actualizar</button>
    <a href="{{ route('videojuegos.index') }}" class="btn btn-secondary">Volver</a>
</form>

@endsection
