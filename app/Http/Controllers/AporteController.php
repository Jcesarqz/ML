<?php

namespace App\Http\Controllers;

use App\Models\Aporte;
use Illuminate\Http\Request;

class AporteController extends Controller
{
    public function list(Request $request)
    {
        $pageSize = (int) $request->integer('pageSize', 10);
        $page = (int) $request->integer('page', 1);
        $search = trim((string) $request->get('search', ''));

        $query = Aporte::query();
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('usuario', 'like', "%$search%")
                  ->orWhere('motivo', 'like', "%$search%")
                  ->orWhere('condicion', 'like', "%$search%");
            });
        }

        $total = $query->count();
        $items = $query->orderByDesc('id')
            ->skip(($page - 1) * $pageSize)
            ->take($pageSize)
            ->get();

        return response()->json([
            'items' => $items,
            'total' => $total,
            'page' => $page,
            'pageSize' => $pageSize,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'usuario' => 'required|string',
            'motivo' => 'required|string|min:3',
            'monto' => 'required|numeric|min:0.01',
            'condicion' => 'required|string|min:3',
        ]);

        $aporte = Aporte::create($data);
        return response()->json($aporte, 201);
    }

    public function update(Request $request, Aporte $aporte)
    {
        $data = $request->validate([
            'usuario' => 'required|string',
            'motivo' => 'required|string|min:3',
            'monto' => 'required|numeric|min:0.01',
            'condicion' => 'required|string|min:3',
        ]);
        $aporte->update($data);
        return response()->json($aporte);
    }

    public function destroy(Aporte $aporte)
    {
        $aporte->delete();
        return response()->json(['deleted' => true]);
    }
}

