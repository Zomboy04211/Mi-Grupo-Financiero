<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Grupo;
use App\Models\GrupoUsuario;
use App\Models\AporteGrupal;

class GrupoController extends Controller
{
    protected function currentDocumento()
    {
        return session('usuario.documento');
    }

    public function index()
    {
        $documento = $this->currentDocumento();
        if (!$documento) {
            return response()->json([], 401);
        }

        $grupos = Grupo::with(['miembros', 'aportes'])
            ->whereHas('miembros', function ($query) use ($documento) {
                $query->where('documento', $documento);
            })
            ->get()
            ->map(function ($grupo) use ($documento) {
                $actual = (float) $grupo->aportes->sum('monto');
                $miAporte = (float) $grupo->aportes->where('documento', $documento)->sum('monto');
                return [
                    'id' => $grupo->id_grupo,
                    'nombre' => $grupo->nombre,
                    'descripcion' => $grupo->descripcion,
                    'objetivo' => (float) $grupo->meta,
                    'actual' => $actual,
                    'miAporte' => $miAporte,
                    'miembros' => $grupo->miembros->count(),
                ];
            });

        return response()->json($grupos);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'descripcion' => 'nullable|string|max:255',
            'objetivo' => 'required|numeric|min:0.01',
            'miembros' => 'required|integer|min:1',
        ]);

        $grupo = Grupo::create([
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'miembros' => $request->miembros,
            'meta' => $request->objetivo,
            'fecha_creacion' => now()->toDateString(),
        ]);

        $documento = $this->currentDocumento();
        if ($documento) {
            GrupoUsuario::create([
                'id_grupo' => $grupo->id_grupo,
                'documento' => $documento,
            ]);
        }

        return response()->json([
            'id' => $grupo->id_grupo,
            'nombre' => $grupo->nombre,
            'descripcion' => $grupo->descripcion,
            'objetivo' => (float) $grupo->meta,
            'actual' => 0,
            'miAporte' => 0,
            'miembros' => $grupo->miembros,
        ], 201);
    }

    public function storeAporte(Request $request)
    {
        $request->validate([
            'id_grupo' => 'required|integer|exists:grupo,id_grupo',
            'monto' => 'required|numeric|min:0.01',
            'fecha' => 'nullable|date',
        ]);

        $documento = $this->currentDocumento();
        if (!$documento) {
            return response()->json(['error' => 'Usuario no autenticado'], 401);
        }

        $aporte = AporteGrupal::create([
            'id_grupo' => $request->id_grupo,
            'documento' => $documento,
            'monto' => $request->monto,
            'fecha' => $request->fecha ?? now()->toDateString(),
        ]);

        return response()->json([
            'id' => $aporte->id_aporte,
            'id_grupo' => $aporte->id_grupo,
            'documento' => $aporte->documento,
            'monto' => (float) $aporte->monto,
            'fecha' => $aporte->fecha,
        ], 201);
    }
}
