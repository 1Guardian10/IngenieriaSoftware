<x-navbar />

<div style="padding: 20px; max-width: 800px; margin: 0 auto;">
    <h1 style="margin-bottom: 20px;">Asignar Viaje a {{ $vehiculo->marca }} {{ $vehiculo->modelo }}</h1>

    <div style="background: #f8f9fa; padding: 15px; border-radius: 4px; margin-bottom: 20px;">
        <p><strong>Placa:</strong> {{ $vehiculo->placa }}</p>
        <p><strong>Capacidad:</strong> {{ $vehiculo->capacidad }} asientos</p>
    </div>

    @if($errors->any())
        <div style="background-color: #f8d7da; color: #721c24; padding: 15px; margin-bottom: 20px; border-radius: 4px;">
            <ul style="margin: 0; padding-left: 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.vehiculos.store-viaje', $vehiculo->id) }}" method="POST" style="background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
        @csrf

        <div style="margin-bottom: 20px;">
            <label for="id_ruta" style="display: block; margin-bottom: 5px; font-weight: bold;">Ruta:</label>
            <select name="id_ruta" id="id_ruta" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
                <option value="">Seleccione una ruta...</option>
                @foreach($rutas as $ruta)
                    <option value="{{ $ruta->id }}" {{ old('id_ruta') == $ruta->id ? 'selected' : '' }}>
                        {{ $ruta->origen }} → {{ $ruta->destino }} (${{ number_format($ruta->precio_base, 2) }})
                    </option>
                @endforeach
            </select>
        </div>

        <div style="margin-bottom: 20px;">
            <label for="fecha_salida" style="display: block; margin-bottom: 5px; font-weight: bold;">Fecha de Salida:</label>
            <input type="date" name="fecha_salida" id="fecha_salida" value="{{ old('fecha_salida') }}" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
        </div>

        <div style="margin-bottom: 20px;">
            <label for="hora_salida" style="display: block; margin-bottom: 5px; font-weight: bold;">Hora de Salida:</label>
            <input type="time" name="hora_salida" id="hora_salida" value="{{ old('hora_salida') }}" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
        </div>

        <div style="margin-bottom: 20px;">
            <label for="duracion_hrs" style="display: block; margin-bottom: 5px; font-weight: bold;">Duración (horas):</label>
            <input type="number" name="duracion_hrs" id="duracion_hrs" value="{{ old('duracion_hrs') }}" step="0.5" min="0" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
        </div>

        <div style="display: flex; gap: 10px; justify-content: flex-end;">
            <a href="{{ route('admin.vehiculos.index') }}" style="padding: 10px 20px; background-color: #6c757d; color: white; text-decoration: none; border-radius: 4px;">
                Cancelar
            </a>
            <button type="submit" style="padding: 10px 20px; background-color: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer;">
                Asignar Viaje
            </button>
        </div>
    </form>
</div>
