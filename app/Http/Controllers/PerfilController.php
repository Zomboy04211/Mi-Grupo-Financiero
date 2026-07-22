<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;

class PerfilController extends Controller
{
    protected function currentDocumento()
    {
        return session('usuario.documento');
    }

    public function update(Request $request)
    {
        $documento = $this->currentDocumento();
        if (!$documento) {
            return response()->json(['error' => 'Usuario no autenticado'], 401);
        }

        $request->validate([
            'nombre' => 'required|string|max:150',
            'correo' => 'required|email|max:150|unique:USUARIO,correo,' . $documento . ',documento',
            'telefono' => 'nullable|string|max:20',
            'password' => 'nullable|string|min:6',
        ]);

        $usuario = Usuario::find($documento);
        if (!$usuario) {
            return response()->json(['error' => 'Usuario no encontrado'], 404);
        }

        $usuario->nombre = $request->nombre;
        $usuario->correo = $request->correo;
        $usuario->telefono = $request->telefono;

        if ($request->filled('password')) {
            $usuario->{'contraseña'} = $request->password;
        }

        $usuario->save();

        session([
            'usuario' => [
                'documento' => $usuario->documento,
                'nombre' => $usuario->nombre,
                'correo' => $usuario->correo,
                'rol_id' => $usuario->rol_id,
            ],
        ]);

        return response()->json([
            'nombre' => $usuario->nombre,
            'correo' => $usuario->correo,
            'telefono' => $usuario->telefono,
            'rol_id' => $usuario->rol_id,
        ]);
    }
}
