<!DOCTYPE html>
<html>
<head>
    <title>Editar Reserva</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="container">
        <h1>Editar Estado de Reserva</h1>
        
        @if($errors->any())
            <div style="color: red;">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif
        
        <form action="{{ url('/reservas/actualizar/' . $reserva->id) }}" method="POST">
            @csrf
            
            <label>Estado:</label><br>
            <select name="estado">
                <option value="pendiente" {{ $reserva->estado == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                <option value="confirmada" {{ $reserva->estado == 'confirmada' ? 'selected' : '' }}>Confirmada</option>
                <option value="cancelada" {{ $reserva->estado == 'cancelada' ? 'selected' : '' }}>Cancelada</option>
            </select><br><br>
            
            <input type="submit" value="Actualizar">
        </form>
        
        <a href="{{ url('/') }}">Volver</a>
    </div>
</body>
</html>