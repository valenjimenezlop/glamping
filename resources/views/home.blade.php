<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservas Glamping</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <main class="container">
        <h1>Reservas Glamping</h1>

        <div class="content">
            <button class="btn"><a href="{{ url('/clientes/crear') }}">Registrar Cliente</a></button>
            <button class="btn"><a href="{{ url('/reservas/crear') }}">Nueva Reserva</a></button>
            <button class="btn"><a href="{{ url('/reservas') }}">Ver Reservas</a></button>
        </div>

        <h3>Últimas Reservas</h3>
        <table class="table">
            <tr>
                <th>Cliente</th>
                <th>Fecha Ingreso</th>
                <th>Fecha Salida</th>
                <th>Tipo</th>
                <th>Estado</th>
            </tr>
            @foreach($reservas as $reserva)
            <tr>
                <td>{{ $reserva->cliente->nombre }}</td>
                <td>{{ $reserva->fecha_ingreso }}</td>
                <td>{{ $reserva->fecha_salida }}</td>
                <td>{{ $reserva->tipo_glamping }}</td>
                <td>{{ $reserva->estado }}</td>
            </tr>
            @endforeach
        </table>
    </main>
</body>
</html>