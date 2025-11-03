<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista de Proyectos</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background-color: #f0f0f0; }
        a, button { text-decoration: none; padding: 6px 12px; border-radius: 4px; }
        .btn { background-color: #4CAF50; color: white; }
        .btn-delete { background-color: #e74c3c; color: white; border: none; }
    </style>
</head>
<body>
    <h1>Gestión de Proyectos</h1>
@if ($valorUf)
    <p><strong> Valor UF de hoy:</strong> ${{ number_format($valorUf, 2, ',', '.') }}</p>
@else
    <p style="color:red;">No se pudo obtener el valor UF.</p>
@endif

   
    <a href="{{ route('proyectos.create') }}" class="btn">+ Nuevo Proyecto</a>

  
    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif


    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Fecha Inicio</th>
                <th>Estado</th>
                <th>Responsable</th>
                <th>Monto</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($proyectos as $proyecto)
            <tr>
                <td>{{ $proyecto->id }}</td>
                <td>{{ $proyecto->nombre }}</td>
                <td>{{ $proyecto->fecha_inicio }}</td>
                <td>{{ $proyecto->estado }}</td>
                <td>{{ $proyecto->responsable }}</td>
                <td>${{ number_format($proyecto->monto, 0, ',', '.') }}</td>
                <td>
                    <a href="{{ route('proyectos.show', $proyecto) }}">Ver</a> |
                    <a href="{{ route('proyectos.edit', $proyecto) }}">Editar</a> |
                    <form action="{{ route('proyectos.destroy', $proyecto) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-delete" onclick="return confirm('¿Eliminar este proyecto?')">Eliminar</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
