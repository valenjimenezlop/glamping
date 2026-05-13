<!DOCTYPE html>
<html>
<head>
    <title>Reservas</title>
    <link rel="stylesheet" href="{{ asset('css/tabla.css') }}">
</head>
<body>
    <h1>Reservas Realizadas</h1>
    
    @if(session('success'))
        <div style="color: green;">{{ session('success') }}</div>
    @endif
    
    <table class="table">
        <tr>
            <th>ID</th>
            <th>Cliente</th>
            <th>Fecha Ingreso</th>
            <th>Fecha Salida</th>
            <th>Tipo Glamping</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
        @foreach($reservas as $reserva)
        <tr>
            <td>{{ $reserva->id }}</td>
            <td>{{ $reserva->nombre_cliente }}</td>
            <td>{{ $reserva->fecha_ingreso }}</td>
            <td>{{ $reserva->fecha_salida }}</td>
            <td>{{ $reserva->tipo_glamping }}</td>
            <td>{{ $reserva->estado }}</td>
            <td class="actions">
                <a href="{{ url('/reservas/editar/' . $reserva->id) }}">Editar</a>
                |
                <a href="{{ url('/reservas/eliminar/' . $reserva->id) }}" 
                   onclick="return confirm('¿Estás seguro?')">Eliminar</a>
            </td>
        </tr>
        @endforeach
    </table>
    
    <a href="{{ url('/') }}">Volver al inicio</a>
</body>
</html>