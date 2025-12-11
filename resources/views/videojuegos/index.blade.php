@extends('layout')

@section('content')

<h1 class="mb-4">Lista de Videojuegos</h1>

<a href="{{ route('videojuegos.create') }}" class="btn btn-primary mb-3">Agregar Videojuego</a>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Título</th>
            <th>Categoría</th>
            <th>Plataforma</th>
            <th>Precio</th>
            <th>Fecha de lanzamiento</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @foreach($videojuegos as $videojuego)
            <tr>
                <td>{{ $videojuego->id }}</td>
                <td>{{ $videojuego->titulo }}</td>
                <td>{{ $videojuego->categoria->nombre }}</td>
                <td>{{ $videojuego->plataforma->nombre }}</td>
                <td>${{ $videojuego->precio }}</td>
                <td>{{ $videojuego->fecha_lanzamiento }}</td>
                <td>
                    <a href="{{ route('videojuegos.edit', $videojuego->id) }}" class="btn btn-warning btn-sm">Editar</a>

                    <form action="{{ route('videojuegos.destroy', $videojuego->id) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar este videojuego?')">Eliminar</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

@endsection
