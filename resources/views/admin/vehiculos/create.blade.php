<x-navbar />

<div style="padding: 20px; max-width: 800px; margin: 0 auto;">
    <h1 style="margin-bottom: 20px;">Agregar Nuevo Vehículo</h1>

    @if($errors->any())
        <div style="background-color: #f8d7da; color: #721c24; padding: 15px; margin-bottom: 20px; border-radius: 4px;">
            <ul style="margin: 0; padding-left: 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.vehiculos.store') }}" method="POST" style="background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
        @csrf

        <div style="margin-bottom: 20px;">
            <label for="placa" style="display: block; margin-bottom: 5px; font-weight: bold;">Placa:</label>
            <input type="text" name="placa" id="placa" value="{{ old('placa') }}" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
        </div>

        <div style="margin-bottom: 20px;">
            <label for="marca" style="display: block; margin-bottom: 5px; font-weight: bold;">Marca:</label>
            <input type="text" name="marca" id="marca" value="{{ old('marca') }}" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
        </div>

        <div style="margin-bottom: 20px;">
            <label for="modelo" style="display: block; margin-bottom: 5px; font-weight: bold;">Modelo:</label>
            <input type="text" name="modelo" id="modelo" value="{{ old('modelo') }}" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
        </div>

        <div style="margin-bottom: 20px;">
            <label for="capacidad" style="display: block; margin-bottom: 5px; font-weight: bold;">Capacidad (asientos):</label>
            <input type="number" name="capacidad" id="capacidad" value="{{ old('capacidad') }}" min="1" max="100" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
        </div>

        <div style="margin-bottom: 20px;">
            <label for="id_chofer" style="display: block; margin-bottom: 5px; font-weight: bold;">Chofer:</label>
            <select name="id_chofer" id="id_chofer" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
                <option value="">Seleccione un chofer...</option>
                @foreach($choferes as $chofer)
                    <option value="{{ $chofer->id }}" {{ old('id_chofer') == $chofer->id ? 'selected' : '' }}>
                        {{ $chofer->persona->nombre }} {{ $chofer->persona->apellido }}
                    </option>
                @endforeach
            </select>
        </div>

        <div style="display: flex; gap: 10px; justify-content: flex-end;">
            <a href="{{ route('admin.vehiculos.index') }}" style="padding: 10px 20px; background-color: #6c757d; color: white; text-decoration: none; border-radius: 4px;">
                Cancelar
            </a>
            <button type="submit" style="padding: 10px 20px; background-color: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer;">
                Guardar Vehículo
            </button>
        </div>
    </form>
</div>
