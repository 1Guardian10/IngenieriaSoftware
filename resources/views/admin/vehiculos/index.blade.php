<x-navbar />

<div style="padding: 20px; max-width: 1200px; margin: 0 auto;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h1>Gestión de Vehículos</h1>
        <a href="{{ route('admin.vehiculos.create') }}" style="padding: 10px 20px; background-color: #28a745; color: white; text-decoration: none; border-radius: 4px;">
            + Agregar Vehículo
        </a>
    </div>

    @if(session('success'))
        <div style="background-color: #d4edda; color: #155724; padding: 15px; margin-bottom: 20px; border-radius: 4px;">
            {{ session('success') }}
        </div>
    @endif

    <div style="background: white; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); overflow: hidden;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead style="background-color: #f8f9fa;">
                <tr>
                    <th style="padding: 15px; text-align: left; border-bottom: 2px solid #dee2e6;">Placa</th>
                    <th style="padding: 15px; text-align: left; border-bottom: 2px solid #dee2e6;">Marca/Modelo</th>
                    <th style="padding: 15px; text-align: left; border-bottom: 2px solid #dee2e6;">Capacidad</th>
                    <th style="padding: 15px; text-align: left; border-bottom: 2px solid #dee2e6;">Chofer</th>
                    <th style="padding: 15px; text-align: left; border-bottom: 2px solid #dee2e6;">Estado</th>
                    <th style="padding: 15px; text-align: left; border-bottom: 2px solid #dee2e6;">Viajes</th>
                    <th style="padding: 15px; text-align: left; border-bottom: 2px solid #dee2e6;">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($vehiculos as $vehiculo)
                    <tr style="border-bottom: 1px solid #dee2e6;">
                        <td style="padding: 15px;">{{ $vehiculo->placa }}</td>
                        <td style="padding: 15px;">{{ $vehiculo->marca }} {{ $vehiculo->modelo }}</td>
                        <td style="padding: 15px;">{{ $vehiculo->capacidad }}</td>
                        <td style="padding: 15px;">
                            @if($vehiculo->chofer && $vehiculo->chofer->persona)
                                {{ $vehiculo->chofer->persona->nombre }} {{ $vehiculo->chofer->persona->apellido }}
                            @else
                                <span style="color: #6c757d;">Sin asignar</span>
                            @endif
                        </td>
                        <td style="padding: 15px;">
                            <span style="padding: 4px 8px; background-color: {{ $vehiculo->estado == 'listo' ? '#28a745' : '#ffc107' }}; color: white; border-radius: 4px; font-size: 12px;">
                                {{ ucfirst($vehiculo->estado) }}
                            </span>
                        </td>
                        <td style="padding: 15px;">{{ $vehiculo->viajes->count() }}</td>
                        <td style="padding: 15px;">
                            <a href="{{ route('admin.vehiculos.asignar-viaje', $vehiculo->id) }}" style="padding: 6px 12px; background-color: #007bff; color: white; text-decoration: none; border-radius: 4px; font-size: 14px;">
                                Asignar Viaje
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="padding: 40px; text-align: center; color: #6c757d;">
                            No hay vehículos registrados
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top: 20px;">
        {{ $vehiculos->links() }}
    </div>
</div>
