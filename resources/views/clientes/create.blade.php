<!DOCTYPE html>
<html>
<head>
    <title>Registrar Cliente</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="container">
        <h1>Registrar Cliente</h1>
        
        <!-- Errores de validación -->
        @if($errors->any())
            <div style="color: red; margin: 10px 0;">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        
        <form action="{{ url('/clientes') }}" method="POST">
            @csrf
            
            <label>Nombre:</label><br>
            <input type="text" name="nombre" value="{{ old('nombre') }}"><br><br>
            
            <label>Correo:</label><br>
            <input type="email" name="correo" value="{{ old('correo') }}"><br><br>
            
            <label>Teléfono:</label><br>
            <input type="text" name="telefono" value="{{ old('telefono') }}"><br><br>
            
            <input type="submit" value="Registrar Cliente">
        </form>
        
        <br>
        <a href="{{ url('/') }}">Volver al inicio</a>
    </div>
</body>
</html>