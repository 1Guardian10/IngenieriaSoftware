<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabla Dinámica</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        :root {
            --primary-color: #64b5f6;
            --primary-hover: #90caf9;
            --text-dark: #333;
            --text-light: #666;
            --border-color: #e0e0e0;
            --bg-light: rgba(255, 255, 255, 0.85);
            --shadow: 0 8px 25px rgba(0, 0, 0, 0.05);
        }
        
        .dynamic-table-container {
            background: var(--bg-light);
            backdrop-filter: blur(10px);
            border-radius: 16px;
            box-shadow: var(--shadow);
            border: 1px solid rgba(255, 255, 255, 0.3);
            overflow: hidden;
            margin-bottom: 30px;
        }
        
        .dynamic-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .dynamic-table thead {
            background: rgba(248, 249, 250, 0.9);
        }
        
        .dynamic-table th {
            padding: 18px 16px;
            text-align: left;
            font-weight: 600;
            color: var(--text-dark);
            border-bottom: 2px solid var(--border-color);
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            white-space: nowrap;
        }
        
        .dynamic-table td {
            padding: 16px;
            border-bottom: 1px solid rgba(224, 224, 224, 0.5);
            color: var(--text-light);
            transition: all 0.3s ease;
        }
        
        .dynamic-table tbody tr {
            transition: all 0.3s ease;
        }
        
        .dynamic-table tbody tr:hover {
            background: rgba(100, 181, 246, 0.05);
            transform: translateY(-1px);
        }
        
        .dynamic-table tbody tr:last-child td {
            border-bottom: none;
        }
        
        /* Estado vacío */
        .empty-state {
            padding: 60px 40px;
            text-align: center;
            color: var(--text-light);
        }
        
        .empty-state-icon {
            font-size: 64px;
            margin-bottom: 20px;
            opacity: 0.5;
        }
        
        .empty-state p {
            font-size: 18px;
            margin-bottom: 0;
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
            background-color: var(--primary-color);
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 500;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            white-space: nowrap;
        }
        
        .action-button:hover {
            background-color: var(--primary-hover);
            transform: translateY(-1px);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
        }
        
        .action-button.view {
            background-color: #17a2b8;
        }
        
        .action-button.view:hover {
            background-color: #138496;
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
        
        /* Badges para estados */
        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: inline-block;
        }
        
        .status-active {
            background-color: #28a745;
            color: white;
        }
        
        .status-inactive {
            background-color: #dc3545;
            color: white;
        }
        
        .status-pending {
            background-color: #ffc107;
            color: #333;
        }
        
        /* Responsive */
        @media (max-width: 1024px) {
            .dynamic-table-container {
                overflow-x: auto;
            }
            
            .dynamic-table {
                min-width: 600px;
            }
        }
        
        @media (max-width: 768px) {
            .action-buttons {
                flex-direction: column;
            }
            
            .action-button {
                justify-content: center;
                font-size: 12px;
                padding: 6px 12px;
            }
            
            .dynamic-table th,
            .dynamic-table td {
                padding: 12px 8px;
                font-size: 13px;
            }
        }
        
        @media (max-width: 480px) {
            .empty-state {
                padding: 40px 20px;
            }
            
            .empty-state-icon {
                font-size: 48px;
            }
        }
        
        /* Utilidades para texto */
        .text-center {
            text-align: center;
        }
        
        .text-right {
            text-align: right;
        }
        
        .text-bold {
            font-weight: 600;
        }
        
        .text-muted {
            color: #999;
        }
    </style>
</head>
<body>
    {{-- resources/views/components/dynamic-table.blade.php --}}
    
    @props(['items', 'headers', 'actions' => ['view'], 'emptyMessage' => 'No hay datos para mostrar.'])

    <div class="dynamic-table-container">
        @if ($items->isEmpty())
            <div class="empty-state">
                <div class="empty-state-icon">📊</div>
                <p>{{ $emptyMessage }}</p>
            </div>
        @else
            <table class="dynamic-table">
                <thead>
                    <tr>
                        @foreach ($headers as $header)
                            <th>{{ $header }}</th>
                        @endforeach
                        @if(count($actions) > 0)
                            <th class="text-center">Acciones</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @foreach ($items as $item)
                        <tr>
                            {{-- Aquí se hace la lógica dinámica para mostrar las celdas --}}
                            @foreach (array_keys($headers) as $key)
                                <td>
                                    @if(isset($item[$key]))
                                        {{-- Detección automática de estados --}}
                                        @if(is_string($item[$key]) && in_array(strtolower($item[$key]), ['activo', 'inactivo', 'pendiente', 'confirmado', 'cancelado']))
                                            @php
                                                $statusClass = 'status-pending';
                                                if (strtolower($item[$key]) === 'activo' || strtolower($item[$key]) === 'confirmado') {
                                                    $statusClass = 'status-active';
                                                } elseif (strtolower($item[$key]) === 'inactivo' || strtolower($item[$key]) === 'cancelado') {
                                                    $statusClass = 'status-inactive';
                                                }
                                            @endphp
                                            <span class="status-badge {{ $statusClass }}">
                                                {{ $item[$key] }}
                                            </span>
                                        @elseif(is_numeric($item[$key]) && strpos($key, 'precio') !== false || strpos($key, 'monto') !== false)
                                            ${{ number_format($item[$key], 2) }}
                                        @else
                                            {{ $item[$key] }}
                                        @endif
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                            @endforeach
                            
                            {{-- Espacio para botones de acciones --}}
                            @if(count($actions) > 0)
                                <td>
                                    <div class="action-buttons">
                                        @if(in_array('view', $actions))
                                            <a href="#" class="action-button view">
                                                <span>👁️</span> Ver
                                            </a>
                                        @endif
                                        
                                        @if(in_array('edit', $actions))
                                            <a href="#" class="action-button edit">
                                                <span>✏️</span> Editar
                                            </a>
                                        @endif
                                        
                                        @if(in_array('delete', $actions))
                                            <form action="#" method="POST" style="display: inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="action-button delete" onclick="return confirm('¿Estás seguro de eliminar este registro?')">
                                                    <span>🗑️</span> Eliminar
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            @endif
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Efecto hover mejorado para filas de la tabla
            const tableRows = document.querySelectorAll('.dynamic-table tbody tr');
            tableRows.forEach(row => {
                row.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-2px)';
                });
                
                row.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(-1px)';
                });
            });
            
            // Confirmación para acciones de eliminar
            const deleteButtons = document.querySelectorAll('.action-button.delete');
            deleteButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    if (!confirm('¿Estás seguro de que deseas eliminar este registro?')) {
                        e.preventDefault();
                    }
                });
            });
        });
    </script>
</body>
</html>