<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Proyecto</title>
</head>
<body>
    <h1>Editar Proyecto</h1>

    <form action="{{ route('proyectos.update', $proyecto) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Nombre:</label><br>
        <input type="text" name="nombre" value="{{ $proyecto->nombre }}" required><br><br>

        <label>Fecha de inicio:</label><br>
        <input type="date" name="fecha_inicio" value="{{ $proyecto->fecha_inicio }}"><br><br>

        <label>Estado:</label><br>
        <input type="text" name="estado" value="{{ $proyecto->estado }}"><br><br>

        <label>Responsable:</label><br>
        <input type="text" name="responsable" value="{{ $proyecto->responsable }}"><br><br>

        <label>Monto:</label><br>
        <input type="number" step="0.01" name="monto" value="{{ $proyecto->monto }}"><br><br>

        <button type="submit">Actualizar</button>
    </form>

    <p><a href="{{ route('proyectos.index') }}">Volver a la lista</a></p>
</body>
</html>
