<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MovimientoFinanciero;
use App\Models\Categoria;
use App\Models\Meta;

class FinanzasController extends Controller
{
    protected function currentDocumento()
    {
        return session('usuario.documento');
    }

    public function transactions(Request $request)
    {
        $documento = $this->currentDocumento();
        if (!$documento) {
            return response()->json([], 401);
        }

        $movimientos = MovimientoFinanciero::with('categoria')
            ->where('documento', $documento)
            ->orderByDesc('id_mov')
            ->get()
            ->map(function ($mov) {
                return [
                    'id' => $mov->id_mov,
                    'tipo' => $mov->tipo,
                    'concepto' => $mov->concepto,
                    'categoria' => $mov->categoria?->nombre ?? null,
                    'monto' => (float) $mov->monto,
                    'fecha' => $mov->fecha,
                ];
            });

        return response()->json($movimientos);
    }

    public function storeTransaction(Request $request)
    {
        $request->validate([
            'tipo' => 'required|in:ingreso,egreso',
            'concepto' => 'required|string|max:150',
            'monto' => 'required|numeric|min:0.01',
            'categoria' => 'required|string|max:100',
            'fecha' => 'required|date',
        ]);

        $documento = $this->currentDocumento();
        if (!$documento) {
            return response()->json(['error' => 'Usuario no autenticado'], 401);
        }

        $categoria = Categoria::firstOrCreate([
            'nombre' => $request->categoria,
            'tipo' => $request->tipo,
        ]);

        $movimiento = MovimientoFinanciero::create([
            'documento' => $documento,
            'tipo' => $request->tipo,
            'categoria_id' => $categoria->categoria_id,
            'monto' => $request->monto,
            'fecha' => $request->fecha,
            'concepto' => $request->concepto,
        ]);

        $movimiento->load('categoria');

        return response()->json([
            'id' => $movimiento->id_mov,
            'tipo' => $movimiento->tipo,
            'concepto' => $movimiento->concepto,
            'categoria' => $movimiento->categoria?->nombre,
            'monto' => (float) $movimiento->monto,
            'fecha' => $movimiento->fecha,
        ], 201);
    }

    public function metas(Request $request)
    {
        $documento = $this->currentDocumento();
        if (!$documento) {
            return response()->json([], 401);
        }

        $metas = Meta::where('documento', $documento)
            ->orderByDesc('id_meta')
            ->get()
            ->map(function ($meta) {
                return [
                    'id' => $meta->id_meta,
                    'nombre' => $meta->nombre,
                    'objetivo' => (float) $meta->objetivo,
                    'fecha' => $meta->fecha_creacion,
                ];
            });

        return response()->json($metas);
    }

    public function storeMeta(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:150',
            'objetivo' => 'required|numeric|min:0.01',
            'fecha' => 'required|date',
        ]);

        $documento = $this->currentDocumento();
        if (!$documento) {
            return response()->json(['error' => 'Usuario no autenticado'], 401);
        }

        $meta = Meta::create([
            'documento' => $documento,
            'nombre' => $request->nombre,
            'id_inversion' => null,
            'objetivo' => $request->objetivo,
            'fecha_creacion' => $request->fecha,
        ]);

        return response()->json([
            'id' => $meta->id_meta,
            'nombre' => $meta->nombre,
            'objetivo' => (float) $meta->objetivo,
            'fecha' => $meta->fecha_creacion,
        ], 201);
    }
}
