<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Vehiculo;

use App\Models\Asiento;

class ChoferController extends Controller
{
    public function index($choferId = null)
    {
        $user = Auth::user();

        if ($choferId) {
            // Solo admin puede ver otros
            if ($user->rol->nombre !== 'Administrador') {
                abort(403, 'No autorizado');
            }
            $targetUserId = $choferId;
        } else {
            $targetUserId = $user->id;
        }
        //buscamos el vehiculo del chofer
        $vehiculo = Vehiculo::with(['viajes' => function($q) {
            $q->where('estado', '!=', 'cancelado')->latest();
        }, 'viajes.ruta'])
        ->where('id_chofer', $targetUserId)
        ->first();

        return view('chofer.dashboard', compact('vehiculo'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'estado' => 'required|in:listo,no disponible,completado',
        ]);

        $vehiculo = Vehiculo::findOrFail($id);

        // Verificar que el usuario sea el chofer del vehículo O sea admin
        if (Auth::user()->id !== $vehiculo->id_chofer && Auth::user()->rol->nombre !== 'Administrador') {
             abort(403, 'No tienes permiso para editar este vehículo.');
        }

        $vehiculo->update(['estado' => $request->estado]);
        return back()->with('success', 'Estado actualizado correctamente.');
    }
}
