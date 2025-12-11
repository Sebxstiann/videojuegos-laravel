<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VideojuegosDB</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-light">

    <div class="min-vh-100 d-flex flex-column justify-content-center align-items-center text-center px-4">

        <h1 class="display-3 fw-bold text-info mb-4">
            VideojuegosDB
        </h1>

        <p class="lead mb-4 text-secondary">
            Bienvenido a tu catálogo de videojuegos. Aquí puedes registrar, editar y administrar
            toda tu colección en una base de datos sencilla y profesional.
        </p>

        <a href="{{ url('videojuegos') }}" class="btn btn-info btn-lg shadow">
            Entrar al catálogo
        </a>

        <footer class="mt-5 text-secondary">
            Proyecto escolar — Laravel CRUD
        </footer>

    </div>

</body>
</html>
