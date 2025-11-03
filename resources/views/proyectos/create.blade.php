<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nuevo Proyecto</title>
</head>
<body>
    <h1>Crear Proyecto</h1>

    <form action="{{ route('proyectos.store') }}" method="POST">
        @csrf
        <label>Nombre:</label><br>
        <input type="text" name="nombre" required><br><br>

        <label>Fecha de inicio:</label><br>
        <input type="date" name="fecha_inicio"><br><br>

        <label>Estado:</label><br>
        <input type="text" name="estado"><br><br>

        <label>Responsable:</label><br>
        <input type="text" name="responsable"><br><br>

        <label>Monto:</label><br>
        <input type="number" step="0.01" name="monto"><br><br>

        <button type="submit">Guardar</button>
    </form>

    <p><a href="{{ route('proyectos.index') }}">Volver a la lista</a></p>
</body>
</html>