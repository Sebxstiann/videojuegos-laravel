@extends('layout')

@section('content')

<h1 class="mb-4">Agregar Videojuego</h1>

<form action="{{ route('videojuegos.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label class="form-label">Título</label>
        <input type="text" name="titulo" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Descripción</label>
        <textarea name="descripcion" class="form-control"></textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Precio</label>
        <input type="number" name="precio" step="0.01" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Fecha de lanzamiento</label>
        <input type="date" name="fecha_lanzamiento" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Categoría</label>
        <select name="categoria_id" class="form-control">
            @foreach($categorias as $categoria)
                <option value="{{ $categoria->id }}">{{ $categoria->nombre }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Plataforma</label>
        <select name="plataforma_id" class="form-control">
            @foreach($plataformas as $plataforma)
                <option value="{{ $plataforma->id }}">{{ $plataforma->nombre }}</option>
            @endforeach
        </select>
    </div>

    <button class="btn btn-success">Guardar</button>
    <a href="{{ route('videojuegos.index') }}" class="btn btn-secondary">Cancelar</a>
</form>

@endsection
