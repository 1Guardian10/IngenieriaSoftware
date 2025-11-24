<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Vehículos</title>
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
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        /* Header */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            flex-wrap: wrap;
            gap: 20px;
        }
        
        .page-header h1 {
            color: #333;
            font-weight: 600;
            font-size: 32px;
        }
        
        .add-button {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 24px;
            background-color: #28a745;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .add-button:hover {
            background-color: #34ce57;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(40, 167, 69, 0.3);
        }
        
        /* Alerta de éxito */
        .success-alert {
            background: rgba(212, 237, 218, 0.9);
            backdrop-filter: blur(10px);
            color: #155724;
            padding: 16px 20px;
            margin-bottom: 30px;
            border-radius: 12px;
            border-left: 4px solid #28a745;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .success-alert::before {
            content: "✓";
            background: #28a745;
            color: white;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 14px;
        }
        
        /* Tabla mejorada */
        .table-container {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(10px);
            border-radius: 16px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.3);
            overflow: hidden;
            margin-bottom: 30px;
        }
        
        .data-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .data-table thead {
            background: rgba(248, 249, 250, 0.9);
        }
        
        .data-table th {
            padding: 18px 16px;
            text-align: left;
            font-weight: 600;
            color: #333;
            border-bottom: 2px solid #e0e0e0;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .data-table td {
            padding: 16px;
            border-bottom: 1px solid #f0f0f0;
            color: #666;
        }
        
        .data-table tbody tr {
            transition: all 0.3s ease;
        }
        
        .data-table tbody tr:hover {
            background: rgba(100, 181, 246, 0.05);
            transform: translateY(-1px);
        }
        
        /* Estados */
        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .status-listo {
            background-color: #28a745;
            color: white;
        }
        
        .status-mantenimiento {
            background-color: #ffc107;
            color: #333;
        }
        
        .status-inactivo {
            background-color: #dc3545;
            color: white;
        }
        
        /* Acciones */
        .action-buttons {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }
        
        .action-button {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            background-color: #64b5f6;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 500;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }
        
        .action-button:hover {
            background-color: #90caf9;
            transform: translateY(-1px);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
        }
        
        .action-button.assign {
            background-color: #007bff;
        }
        
        .action-button.assign:hover {
            background-color: #3399ff;
        }
        
        .action-button.edit {
            background-color: #ffc107;
        }
        
        .action-button.edit:hover {
            background-color: #ffd54f;
        }
        
        .action-button.delete {
            background-color: #dc3545;
        }
        
        .action-button.delete:hover {
            background-color: #e57373;
        }
        
        /* Estado vacío */
        .empty-state {
            padding: 60px 40px;
            text-align: center;
            color: #666;
        }
        
        .empty-state-icon {
            font-size: 64px;
            margin-bottom: 20px;
            opacity: 0.5;
        }
        
        .empty-state p {
            font-size: 18px;
            margin-bottom: 25px;
        }
        
        /* Paginación */
        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            margin-top: 30px;
        }
        
        .pagination a, 
        .pagination span {
            padding: 10px 16px;
            border-radius: 8px;
            text-decoration: none;
            color: #333;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .pagination a:hover {
            background-color: #64b5f6;
            color: white;
        }
        
        .pagination .current {
            background-color: #64b5f6;
            color: white;
        }
        
        .pagination .disabled {
            color: #ccc;
            cursor: not-allowed;
        }
        
        /* Responsive */
        @media (max-width: 1024px) {
            .table-container {
                overflow-x: auto;
            }
            
            .data-table {
                min-width: 800px;
            }
        }
        
        @media (max-width: 768px) {
            .page-header {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .page-header h1 {
                font-size: 28px;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .action-button {
                justify-content: center;
            }
        }
        
        @media (max-width: 480px) {
            .container {
                padding: 15px;
            }
            
            .data-table th,
            .data-table td {
                padding: 12px 8px;
                font-size: 13px;
            }
            
            .empty-state {
                padding: 40px 20px;
            }
            
            .empty-state-icon {
                font-size: 48px;
            }
        }
    </style>
</head>
<body>
    <x-navbar />
    
    <div class="container">
        <!-- Header -->
        <div class="page-header">
            <h1>Gestión de Vehículos</h1>
            <a href="{{ route('admin.vehiculos.create') }}" class="add-button">
                <span>+</span> Agregar Vehículo
            </a>
        </div>

        <!-- Alerta de éxito -->
        @if(session('success'))
            <div class="success-alert">
                {{ session('success') }}
            </div>
        @endif

        <!-- Tabla de vehículos -->
        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Placa</th>
                        <th>Marca/Modelo</th>
                        <th>Capacidad</th>
                        <th>Chofer</th>
                        <th>Estado</th>
                        <th>Viajes</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($vehiculos as $vehiculo)
                        <tr>
                            <td style="font-weight: 600; color: #333;">{{ $vehiculo->placa }}</td>
                            <td>
                                <div style="font-weight: 600; color: #333;">{{ $vehiculo->marca }} {{ $vehiculo->modelo }}</div>
                            </td>
                            <td>
                                <div style="display: flex; align-items: center; gap: 6px;">
                                    <span>👥</span>
                                    <span>{{ $vehiculo->capacidad }} pasajeros</span>
                                </div>
                            </td>
                            <td>
                                @if($vehiculo->chofer && $vehiculo->chofer->persona)
                                    <div style="display: flex; align-items: center; gap: 6px;">
                                        <span>👨‍💼</span>
                                        <span>{{ $vehiculo->chofer->persona->nombre }} {{ $vehiculo->chofer->persona->apellido }}</span>
                                    </div>
                                @else
                                    <span style="color: #999; display: flex; align-items: center; gap: 6px;">
                                        <span>❌</span>
                                        Sin asignar
                                    </span>
                                @endif
                            </td>
                            <td>
                                @php
                                    $statusClass = 'status-mantenimiento';
                                    if ($vehiculo->estado == 'listo') {
                                        $statusClass = 'status-listo';
                                    } elseif ($vehiculo->estado == 'inactivo') {
                                        $statusClass = 'status-inactivo';
                                    }
                                @endphp
                                <span class="status-badge {{ $statusClass }}">
                                    {{ ucfirst($vehiculo->estado) }}
                                </span>
                            </td>
                            <td>
                                <div style="display: flex; align-items: center; gap: 6px;">
                                    <span>🛣️</span>
                                    <span>{{ $vehiculo->viajes->count() }}</span>
                                </div>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <a href="{{ route('admin.vehiculos.asignar-viaje', $vehiculo->id) }}" class="action-button assign">
                                        <span>📅</span> Asignar Viaje
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="empty-state">
                                    <div class="empty-state-icon">🚗</div>
                                    <p>No hay vehículos registrados</p>
                                    <a href="{{ route('admin.vehiculos.create') }}" class="add-button">
                                        <span>+</span> Agregar Primer Vehículo
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Paginación -->
        @if($vehiculos->hasPages())
            <div class="pagination">
                {{ $vehiculos->links() }}
            </div>
        @endif
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Efecto hover mejorado para filas de la tabla
            const tableRows = document.querySelectorAll('.data-table tbody tr');
            tableRows.forEach(row => {
                row.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-2px)';
                });
                
                row.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(-1px)';
                });
            });
            
            // Auto-ocultar alerta de éxito después de 5 segundos
            const successAlert = document.querySelector('.success-alert');
            if (successAlert) {
                setTimeout(() => {
                    successAlert.style.opacity = '0';
                    setTimeout(() => {
                        successAlert.remove();
                    }, 500);
                }, 5000);
                
                // Cierre manual al hacer clic
                successAlert.addEventListener('click', function() {
                    this.style.opacity = '0';
                    setTimeout(() => {
                        this.remove();
                    }, 500);
                });
            }
        });
    </script>
</body>
</html>