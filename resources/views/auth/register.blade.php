<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #e3f2fd 0%, #f3e5f5 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        .register-container {
            width: 100%;
            max-width: 500px;
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(10px);
            border-radius: 16px;
            padding: 40px 30px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        
        .register-header {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .register-header h2 {
            color: #333;
            font-weight: 600;
            font-size: 28px;
            margin-bottom: 8px;
        }
        
        .error-container {
            background-color: rgba(255, 235, 235, 0.8);
            border-left: 4px solid #ff6b6b;
            padding: 12px 15px;
            margin-bottom: 20px;
            border-radius: 4px;
        }
        
        .error-container ul {
            list-style: none;
        }
        
        .error-container li {
            color: #d32f2f;
            font-size: 14px;
            margin-bottom: 5px;
        }
        
        .form-section {
            margin-bottom: 25px;
        }
        
        .section-title {
            color: #333;
            font-weight: 600;
            font-size: 18px;
            padding-bottom: 10px;
            border-bottom: 1px solid #e0e0e0;
            margin-bottom: 20px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 500;
            font-size: 14px;
        }
        
        .input-field {
            width: 100%;
            padding: 14px 16px;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            font-size: 15px;
            transition: all 0.3s ease;
            background-color: rgba(255, 255, 255, 0.8);
        }
        
        .input-field:focus {
            outline: none;
            border-color: #90caf9;
            box-shadow: 0 0 0 3px rgba(144, 202, 249, 0.2);
        }
        
        .submit-btn {
            width: 100%;
            padding: 14px;
            background-color: #90caf9;
            color: #333;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
        }
        
        .submit-btn:hover {
            background-color: #64b5f6;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        
        .login-link {
            text-align: center;
            margin-top: 25px;
            color: #666;
            font-size: 14px;
        }
        
        .login-link a {
            color: #64b5f6;
            text-decoration: none;
            font-weight: 500;
        }
        
        .login-link a:hover {
            text-decoration: underline;
        }
        
        .form-row {
            display: flex;
            gap: 15px;
        }
        
        .form-row .form-group {
            flex: 1;
        }
        
        @media (max-width: 480px) {
            .register-container {
                padding: 30px 20px;
            }
            
            .register-header h2 {
                font-size: 24px;
            }
            
            .form-row {
                flex-direction: column;
                gap: 0;
            }
        }
    </style>
</head>
<body>
    <div class="register-container">
        <div class="register-header">
            <h2>Registro</h2>
        </div>
        
        <!-- Ejemplo de mensajes de error -->
        <div class="error-container" style="display: none;">
            <ul>
                <li>El correo electrónico es obligatorio</li>
                <li>La contraseña debe tener al menos 8 caracteres</li>
            </ul>
        </div>

        <form action="{{ route('register') }}" method="POST">
            @csrf
            
            <div class="form-section">
                <h3 class="section-title">Datos Personales</h3>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="nombre">Nombre:</label>
                        <input type="text" name="nombre" id="nombre" value="{{ old('nombre') }}" class="input-field" placeholder="Tu nombre" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="apellido">Apellido:</label>
                        <input type="text" name="apellido" id="apellido" value="{{ old('apellido') }}" class="input-field" placeholder="Tu apellido" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="telefono">Teléfono:</label>
                    <input type="text" name="telefono" id="telefono" value="{{ old('telefono') }}" class="input-field" placeholder="Tu teléfono" required>
                </div>
                
                <div class="form-group">
                    <label for="direccion">Dirección:</label>
                    <input type="text" name="direccion" id="direccion" value="{{ old('direccion') }}" class="input-field" placeholder="Tu dirección" required>
                </div>
            </div>
            
            <div class="form-section">
                <h3 class="section-title">Datos de Cuenta</h3>
                
                <div class="form-group">
                    <label for="name">Nombre de Usuario:</label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" class="input-field" placeholder="Nombre de usuario" required>
                </div>
                
                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" class="input-field" placeholder="tu@email.com" required>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="password">Contraseña:</label>
                        <input type="password" name="password" id="password" class="input-field" placeholder="••••••••" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="password_confirmation">Confirmar Contraseña:</label>
                        <input type="password" name="password_confirmation" id="password_confirmation" class="input-field" placeholder="••••••••" required>
                    </div>
                </div>
            </div>
            
            <button type="submit" class="submit-btn">Registrarse</button>
        </form>
        
        <p class="login-link">
            ¿Ya tienes cuenta? <a href="{{ route('login') }}">Inicia Sesión</a>
        </p>
    </div>
</body>
</html>