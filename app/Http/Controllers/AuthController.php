<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;

class AuthController extends Controller
{
    public function index()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'correo' => 'required|email',
            'password' => 'required'
        ]);

        $usuario = Usuario::where('correo', $request->correo)->first();

        if (!$usuario) {
            return back()->with('error', 'Usuario no encontrado');
        }

        if ($usuario->{'contraseña'} != $request->password) {
            return back()->with('error', 'Contraseña incorrecta');
        }

        session([
            'usuario' => [
                'documento' => $usuario->documento,
                'nombre' => $usuario->nombre,
                'correo' => $usuario->correo,
                'rol_id' => $usuario->rol_id
            ]
        ]);

        return redirect('/dashboard');
    }

    public function registro(Request $request)
    {
        $request->validate([
            'documento' => 'required',
            'nombre' => 'required',
            'correo' => 'required|email',
            'password' => 'required|min:6'
        ]);

        $correoExiste = Usuario::where('correo', $request->correo)->first();

        if ($correoExiste) {
            return back()->with('error', 'El correo ya se encuentra registrado');
        }

        $documentoExiste = Usuario::where('documento', $request->documento)->first();

        if ($documentoExiste) {
            return back()->with('error', 'El documento ya se encuentra registrado');
        }

        $usuario = new Usuario();

        $usuario->documento = $request->documento;
        $usuario->nombre = $request->nombre;
        $usuario->correo = $request->correo;
        $usuario->telefono = $request->telefono;
        $usuario->{'contraseña'} = $request->password;
        $usuario->rol_id = 1;
        $usuario->estado = 'ACTIVO';

        $usuario->save();

        session([
            'usuario' => [
                'documento' => $usuario->documento,
                'nombre' => $usuario->nombre,
                'correo' => $usuario->correo,
                'rol_id' => $usuario->rol_id
            ]
        ]);

        return redirect('/dashboard');
    }

    public function logout()
    {
    session()->flush();

    return redirect('/');
    }
}