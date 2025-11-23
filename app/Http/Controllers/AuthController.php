<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Persona;
use App\Models\Rol;

class AuthController extends Controller
{
    //cargar vista de login
    public function showLogin()
    {
        return view('auth.login');
    }

    //funcion para loguearse
    public function login(Request $request)
    {
        //validar datos
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        //crear la sesion y redirigir al index
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended(route('vehiculos.index'));
        }

        //en caso de error 
        return back()->withErrors([
            'email' => 'Las credenciales proporcionadas no coinciden con nuestros registros.',
        ])->onlyInput('email');
    }

    //cargar la vista de registro
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        //validar los datos pora registar usuario
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'telefono' => 'required|string|max:20',
            'direccion' => 'required|string|max:255',
            'name' => 'required|string|max:255|unique:users', // nombre de usuario
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // crear Persona
        $persona = Persona::create([
            'nombre' => $validated['nombre'],
            'apellido' => $validated['apellido'],
            'telefono' => $validated['telefono'],
            'direccion' => $validated['direccion'],
        ]);

        // encontrar o crear el rol
        $rol = Rol::firstOrCreate(['nombre' => 'Pasajero']);

        // crear usuario
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'id_persona' => $persona->id,
            'id_rol' => $rol->id,
        ]);
        //crear sesion
        Auth::login($user);
        //redirigir a vista
        return redirect(route('vehiculos.index'));
    }

    //funcion para cerrar sesion
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/vehiculos');
    }
}
