<div style="max-width: 500px; margin: 50px auto; padding: 20px; border: 1px solid #ddd; border-radius: 8px;">
    <h2 style="text-align: center;">Registro</h2>
    
    @if ($errors->any())
        <div style="color: red; margin-bottom: 15px;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('register') }}" method="POST">
        @csrf
        
        <h3 style="border-bottom: 1px solid #eee; padding-bottom: 10px;">Datos Personales</h3>
        
        <div style="margin-bottom: 15px;">
            <label for="nombre">Nombre:</label><br>
            <input type="text" name="nombre" id="nombre" value="{{ old('nombre') }}" required style="width: 100%; padding: 8px; margin-top: 5px;">
        </div>
        
        <div style="margin-bottom: 15px;">
            <label for="apellido">Apellido:</label><br>
            <input type="text" name="apellido" id="apellido" value="{{ old('apellido') }}" required style="width: 100%; padding: 8px; margin-top: 5px;">
        </div>
        
        <div style="margin-bottom: 15px;">
            <label for="telefono">Teléfono:</label><br>
            <input type="text" name="telefono" id="telefono" value="{{ old('telefono') }}" required style="width: 100%; padding: 8px; margin-top: 5px;">
        </div>
        
        <div style="margin-bottom: 15px;">
            <label for="direccion">Dirección:</label><br>
            <input type="text" name="direccion" id="direccion" value="{{ old('direccion') }}" required style="width: 100%; padding: 8px; margin-top: 5px;">
        </div>
        
        <h3 style="border-bottom: 1px solid #eee; padding-bottom: 10px; margin-top: 20px;">Datos de Cuenta</h3>
        
        <div style="margin-bottom: 15px;">
            <label for="name">Nombre de Usuario:</label><br>
            <input type="text" name="name" id="name" value="{{ old('name') }}" required style="width: 100%; padding: 8px; margin-top: 5px;">
        </div>
        
        <div style="margin-bottom: 15px;">
            <label for="email">Email:</label><br>
            <input type="email" name="email" id="email" value="{{ old('email') }}" required style="width: 100%; padding: 8px; margin-top: 5px;">
        </div>
        
        <div style="margin-bottom: 15px;">
            <label for="password">Contraseña:</label><br>
            <input type="password" name="password" id="password" required style="width: 100%; padding: 8px; margin-top: 5px;">
        </div>
        
        <div style="margin-bottom: 15px;">
            <label for="password_confirmation">Confirmar Contraseña:</label><br>
            <input type="password" name="password_confirmation" id="password_confirmation" required style="width: 100%; padding: 8px; margin-top: 5px;">
        </div>
        
        <button type="submit" style="width: 100%; padding: 10px; background-color: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer;">Registrarse</button>
    </form>
    
    <p style="text-align: center; margin-top: 15px;">
        ¿Ya tienes cuenta? <a href="{{ route('login') }}">Inicia Sesión</a>
    </p>
</div>
