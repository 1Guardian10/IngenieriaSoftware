<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agregar Nuevo Vehículo</title>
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
        }
        
        .container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }
        
        /* Header */
        .page-header {
            margin-bottom: 30px;
        }
        
        .page-header h1 {
            color: #333;
            font-weight: 600;
            font-size: 32px;
            margin-bottom: 10px;
        }
        
        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #64b5f6;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .back-link:hover {
            transform: translateX(-4px);
        }
        
        /* Alertas de error */
        .error-container {
            background: rgba(248, 215, 218, 0.9);
            backdrop-filter: blur(10px);
            color: #721c24;
            padding: 16px 20px;
            margin-bottom: 30px;
            border-radius: 12px;
            border-left: 4px solid #dc3545;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        
        .error-container ul {
            list-style: none;
        }
        
        .error-container li {
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .error-container li::before {
            content: "⚠";
            font-size: 14px;
        }
        
        /* Formulario */
        .form-card {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(10px);
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        .form-label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 600;
            font-size: 14px;
        }
        
        .form-input {
            width: 100%;
            padding: 14px 16px;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            font-size: 15px;
            transition: all 0.3s ease;
            background-color: rgba(255, 255, 255, 0.8);
        }
        
        .form-input:focus {
            outline: none;
            border-color: #90caf9;
            box-shadow: 0 0 0 3px rgba(144, 202, 249, 0.2);
        }
        
        .form-select {
            width: 100%;
            padding: 14px 16px;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            font-size: 15px;
            transition: all 0.3s ease;
            background-color: rgba(255, 255, 255, 0.8);
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%23666' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 16px center;
            background-size: 16px;
        }
        
        .form-select:focus {
            outline: none;
            border-color: #90caf9;
            box-shadow: 0 0 0 3px rgba(144, 202, 249, 0.2);
        }
        
        /* Botones */
        .form-actions {
            display: flex;
            gap: 15px;
            justify-content: flex-end;
            margin-top: 30px;
            padding-top: 25px;
            border-top: 1px solid #e0e0e0;
        }
        
        .cancel-button {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 14px 28px;
            background-color: #6c757d;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .cancel-button:hover {
            background-color: #5a6268;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }
        
        .submit-button {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 14px 28px;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .submit-button:hover {
            background-color: #34ce57;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(40, 167, 69, 0.3);
        }
        
        /* Iconos para campos */
        .input-with-icon {
            position: relative;
        }
        
        .input-icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #666;
            pointer-events: none;
        }
        
        .input-with-icon .form-input,
        .input-with-icon .form-select {
            padding-left: 45px;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .container {
                padding: 15px;
            }
            
            .form-card {
                padding: 30px 25px;
            }
            
            .page-header h1 {
                font-size: 28px;
            }
            
            .form-actions {
                flex-direction: column;
            }
            
            .cancel-button,
            .submit-button {
                justify-content: center;
            }
        }
        
        @media (max-width: 480px) {
            .form-card {
                padding: 25px 20px;
            }
            
            .page-header h1 {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>
    <x-navbar />
    
    <div class="container">
        <!-- Header -->
        <div class="page-header">
            <h1>Agregar Nuevo Vehículo</h1>
            <a href="{{ route('admin.vehiculos.index') }}" class="back-link">
                <span>←</span> Volver a la lista de vehículos
            </a>
        </div>

        <!-- Alertas de error -->
        @if($errors->any())
            <div class="error-container">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Formulario -->
        <form action="{{ route('admin.vehiculos.store') }}" method="POST" class="form-card">
            @csrf

            <div class="form-group">
                <label for="placa" class="form-label">Placa del Vehículo</label>
                <div class="input-with-icon">
                    <span class="input-icon">🚗</span>
                    <input type="text" name="placa" id="placa" value="{{ old('placa') }}" required class="form-input" placeholder="Ej: ABC123">
                </div>
            </div>

            <div class="form-group">
                <label for="marca" class="form-label">Marca</label>
                <div class="input-with-icon">
                    <span class="input-icon">🏭</span>
                    <input type="text" name="marca" id="marca" value="{{ old('marca') }}" required class="form-input" placeholder="Ej: Toyota, Hyundai, etc.">
                </div>
            </div>

            <div class="form-group">
                <label for="modelo" class="form-label">Modelo</label>
                <div class="input-with-icon">
                    <span class="input-icon">📋</span>
                    <input type="text" name="modelo" id="modelo" value="{{ old('modelo') }}" required class="form-input" placeholder="Ej: Hiace, Grand i10, etc.">
                </div>
            </div>

            <div class="form-group">
                <label for="capacidad" class="form-label">Capacidad (número de asientos)</label>
                <div class="input-with-icon">
                    <span class="input-icon">👥</span>
                    <input type="number" name="capacidad" id="capacidad" value="{{ old('capacidad') }}" min="1" max="100" required class="form-input" placeholder="Ej: 15">
                </div>
            </div>

            <div class="form-group">
                <label for="id_chofer" class="form-label">Chofer Asignado</label>
                <div class="input-with-icon">
                    <span class="input-icon">👨‍💼</span>
                    <select name="id_chofer" id="id_chofer" required class="form-select">
                        <option value="">Seleccione un chofer...</option>
                        @foreach($choferes as $chofer)
                            <option value="{{ $chofer->id }}" {{ old('id_chofer') == $chofer->id ? 'selected' : '' }}>
                                {{ $chofer->persona->nombre }} {{ $chofer->persona->apellido }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('admin.vehiculos.index') }}" class="cancel-button">
                    <span>✕</span> Cancelar
                </a>
                <button type="submit" class="submit-button">
                    <span>✓</span> Guardar Vehículo
                </button>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Efectos de focus mejorados
            const formInputs = document.querySelectorAll('.form-input, .form-select');
            
            formInputs.forEach(input => {
                input.addEventListener('focus', function() {
                    this.parentElement.style.transform = 'translateY(-2px)';
                });
                
                input.addEventListener('blur', function() {
                    this.parentElement.style.transform = 'translateY(0)';
                });
            });
            
            // Validación en tiempo real para capacidad
            const capacidadInput = document.getElementById('capacidad');
            if (capacidadInput) {
                capacidadInput.addEventListener('input', function() {
                    const value = parseInt(this.value);
                    if (value < 1) {
                        this.value = 1;
                    } else if (value > 100) {
                        this.value = 100;
                    }
                });
            }
            
            // Efecto de carga al enviar el formulario
            const form = document.querySelector('form');
            form.addEventListener('submit', function() {
                const submitButton = this.querySelector('.submit-button');
                if (submitButton) {
                    submitButton.innerHTML = '<span>⏳</span> Guardando...';
                    submitButton.disabled = true;
                }
            });
        });
    </script>
</body>
</html>