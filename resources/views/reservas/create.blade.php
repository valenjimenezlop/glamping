<!DOCTYPE html>
<html>
<head>
    <title>Registrar Reserva</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="container">
        <h1>Registrar Reserva</h1>
        
        @if($errors->any())
            <div style="color: red;">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif
        
        <form action="{{ url('/reservas') }}" method="POST">
            @csrf
            
            <label>Cliente:</label><br>
            <select name="cliente_id">
                <option value="">Seleccionar cliente</option>
                @foreach($clientes as $cliente)
                    <option value="{{ $cliente->id }}">{{ $cliente->nombre }}</option>
                @endforeach
            </select><br><br>
            
            <label>Fecha de Ingreso:</label><br>
            <input type="date" name="fecha_ingreso"><br><br>
            
            <label>Fecha de Salida:</label><br>
            <input type="date" name="fecha_salida"><br><br>
            
            <label>Tipo de Glamping:</label><br>
            <select name="tipo_glamping">
                <option value="">Seleccionar</option>
                <option value="cabaña">Cabaña</option>
                <option value="burbuja">Burbuja</option>
                <option value="domo">Domo</option>
            </select><br><br>
            
            <label>Estado:</label><br>
            <select name="estado">
                <option value="">Seleccionar</option>
                <option value="pendiente">Pendiente</option>
                <option value="confirmada">Confirmada</option>
                <option value="cancelada">Cancelada</option>
            </select><br><br>
            
            <input type="submit" value="Hacer Reserva">
        </form>
        
        <br>
        <a href="{{ url('/') }}">Volver al inicio</a>
        <a href="{{ url('/reservas') }}">Ver reservas</a>
    </div>
</body>
</html>