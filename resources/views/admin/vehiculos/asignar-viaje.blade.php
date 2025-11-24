<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Asignar Viaje</title>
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
        
        /* Información del vehículo */
        .vehicle-info {
            background: rgba(248, 249, 250, 0.9);
            backdrop-filter: blur(10px);
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 30px;
            border-left: 4px solid #64b5f6;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }
        
        .vehicle-info p {
            margin-bottom: 8px;
            color: #333;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .vehicle-info strong {
            min-width: 80px;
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
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .submit-button:hover {
            background-color: #3399ff;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 123, 255, 0.3);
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
        
        /* Grid para campos de fecha y hora */
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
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
            
            .form-grid {
                grid-template-columns: 1fr;
                gap: 0;
            }
        }
        
        @media (max-width: 480px) {
            .form-card {
                padding: 25px 20px;
            }
            
            .page-header h1 {
                font-size: 24px;
            }
            
            .vehicle-info {
                padding: 15px;
            }
        }
    </style>
</head>
<body>
    <x-navbar />
    
    <div class="container">
        <!-- Header -->
        <div class="page-header">
            <h1>Asignar Viaje a {{ $vehiculo->marca }} {{ $vehiculo->modelo }}</h1>
            <a href="{{ route('admin.vehiculos.index') }}" class="back-link">
                <span>←</span> Volver a la gestión de vehículos
            </a>
        </div>

        <!-- Información del vehículo -->
        <div class="vehicle-info">
            <p>
                <span>🚗</span>
                <strong>Placa:</strong> {{ $vehiculo->placa }}
            </p>
            <p>
                <span>👥</span>
                <strong>Capacidad:</strong> {{ $vehiculo->capacidad }} asientos
            </p>
            @if($vehiculo->chofer && $vehiculo->chofer->persona)
            <p>
                <span>👨‍💼</span>
                <strong>Chofer:</strong> {{ $vehiculo->chofer->persona->nombre }} {{ $vehiculo->chofer->persona->apellido }}
            </p>
            @endif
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
        <form action="{{ route('admin.vehiculos.store-viaje', $vehiculo->id) }}" method="POST" class="form-card">
            @csrf

            <div class="form-group">
                <label for="id_ruta" class="form-label">Ruta del Viaje</label>
                <div class="input-with-icon">
                    <span class="input-icon">🛣️</span>
                    <select name="id_ruta" id="id_ruta" required class="form-select">
                        <option value="">Seleccione una ruta...</option>
                        @foreach($rutas as $ruta)
                            <option value="{{ $ruta->id }}" {{ old('id_ruta') == $ruta->id ? 'selected' : '' }}>
                                {{ $ruta->origen }} → {{ $ruta->destino }} (${{ number_format($ruta->precio_base, 2) }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label for="fecha_salida" class="form-label">Fecha de Salida</label>
                    <div class="input-with-icon">
                        <span class="input-icon">📅</span>
                        <input type="date" name="fecha_salida" id="fecha_salida" value="{{ old('fecha_salida') }}" required class="form-input" min="{{ date('Y-m-d') }}">
                    </div>
                </div>

                <div class="form-group">
                    <label for="hora_salida" class="form-label">Hora de Salida</label>
                    <div class="input-with-icon">
                        <span class="input-icon">⏰</span>
                        <input type="time" name="hora_salida" id="hora_salida" value="{{ old('hora_salida') }}" required class="form-input">
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label for="duracion_hrs" class="form-label">Duración Estimada (horas)</label>
                <div class="input-with-icon">
                    <span class="input-icon">⏱️</span>
                    <input type="number" name="duracion_hrs" id="duracion_hrs" value="{{ old('duracion_hrs') }}" step="0.5" min="0.5" max="24" required class="form-input" placeholder="Ej: 2.5">
                </div>
                <small style="color: #666; margin-top: 5px; display: block;">Puede usar valores decimales (ej: 1.5 para una hora y media)</small>
            </div>

            <div class="form-actions">
                <a href="{{ route('admin.vehiculos.index') }}" class="cancel-button">
                    <span>✕</span> Cancelar
                </a>
                <button type="submit" class="submit-button">
                    <span>🚀</span> Asignar Viaje
                </button>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Establecer fecha mínima como hoy
            const fechaInput = document.getElementById('fecha_salida');
            if (fechaInput && !fechaInput.value) {
                const today = new Date().toISOString().split('T')[0];
                fechaInput.value = today;
            }

            // Establecer hora por defecto (próxima hora en punto)
            const horaInput = document.getElementById('hora_salida');
            if (horaInput && !horaInput.value) {
                const now = new Date();
                const nextHour = new Date(now.getTime() + 60 * 60 * 1000);
                const hours = nextHour.getHours().toString().padStart(2, '0');
                const minutes = '00';
                horaInput.value = `${hours}:${minutes}`;
            }

            // Validación de duración
            const duracionInput = document.getElementById('duracion_hrs');
            if (duracionInput) {
                duracionInput.addEventListener('input', function() {
                    const value = parseFloat(this.value);
                    if (value < 0.5) {
                        this.value = 0.5;
                    } else if (value > 24) {
                        this.value = 24;
                    }
                });
            }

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

            // Efecto de carga al enviar el formulario
            const form = document.querySelector('form');
            form.addEventListener('submit', function() {
                const submitButton = this.querySelector('.submit-button');
                if (submitButton) {
                    submitButton.innerHTML = '<span>⏳</span> Asignando Viaje...';
                    submitButton.disabled = true;
                }
            });
        });
    </script>
</body>
</html>