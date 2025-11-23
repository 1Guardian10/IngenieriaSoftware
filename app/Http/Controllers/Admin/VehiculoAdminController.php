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
    //listar los vehiculos con chofer y ruta
    public function index()
    {
        $vehiculos = Vehiculo::with(['chofer.persona', 'viajes.ruta'])->paginate(10);
        return view('admin.vehiculos.index', compact('vehiculos'));
    }
    // sacar los choferes 
    public function create()
    {
        //traer los usuarios con rol chofer y datos del chofer de la table persona
        $choferes = User::whereHas('rol', function($query) {
            $query->where('nombre', 'Chofer');
        })->with('persona')->get();
        
        return view('admin.vehiculos.create', compact('choferes'));
    }
    // fucnion para crear vehiculo
    public function store(Request $request)
    {
        //validacion de los datos
        $validated = $request->validate([
            'placa' => 'required|string|max:10|unique:vehiculos',
            'marca' => 'required|string|max:100',
            'modelo' => 'required|string|max:100',
            'capacidad' => 'required|integer|min:1|max:100',
            'id_chofer' => 'required|exists:users,id',
        ]);
        //asignar estado listo para partir
        $validated['estado'] = 'listo';

        Vehiculo::create($validated);

        return redirect()->route('admin.vehiculos.index')->with('success', 'Vehículo creado exitosamente.');
    }
    //cargar la vista para asignar viajes-ruta
    public function asignarViaje($id)
    {
        $vehiculo = Vehiculo::findOrFail($id);
        $rutas = Ruta::all();
        
        return view('admin.vehiculos.asignar-viaje', compact('vehiculo', 'rutas'));
    }

    public function storeViaje(Request $request, $id)
    {
        //validar datos del formulario de viaje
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
