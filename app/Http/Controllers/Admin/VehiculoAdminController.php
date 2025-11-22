<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Vehiculo;
use App\Models\Viaje;
use App\Models\Ruta;
use App\Models\User;

class VehiculoAdminController extends Controller
{
    public function index()
    {
        $vehiculos = Vehiculo::with(['chofer.persona', 'viajes.ruta'])->paginate(10);
        return view('admin.vehiculos.index', compact('vehiculos'));
    }

    public function create()
    {
        $choferes = User::whereHas('rol', function($query) {
            $query->where('nombre', 'Chofer');
        })->with('persona')->get();
        
        return view('admin.vehiculos.create', compact('choferes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'placa' => 'required|string|max:10|unique:vehiculos',
            'marca' => 'required|string|max:100',
            'modelo' => 'required|string|max:100',
            'capacidad' => 'required|integer|min:1|max:100',
            'id_chofer' => 'required|exists:users,id',
        ]);

        $validated['estado'] = 'listo';

        Vehiculo::create($validated);

        return redirect()->route('admin.vehiculos.index')->with('success', 'Vehículo creado exitosamente.');
    }

    public function asignarViaje($id)
    {
        $vehiculo = Vehiculo::findOrFail($id);
        $rutas = Ruta::all();
        
        return view('admin.vehiculos.asignar-viaje', compact('vehiculo', 'rutas'));
    }

    public function storeViaje(Request $request, $id)
    {
        $validated = $request->validate([
            'fecha_salida' => 'required|date',
            'hora_salida' => 'required',
            'id_ruta' => 'required|exists:rutas,id',
            'duracion_hrs' => 'required|numeric|min:0',
        ]);

        $validated['id_vehiculo'] = $id;
        $validated['estado'] = 'programado';

        Viaje::create($validated);

        return redirect()->route('admin.vehiculos.index')->with('success', 'Viaje asignado exitosamente.');
    }
}
