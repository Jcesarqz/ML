<?php

namespace App\Http\Controllers;

use App\Models\Capital;
use App\Models\Aporte;
use Illuminate\Http\Request;

class CapitalController extends Controller
{
    public function list(Request $request)
    {
        $pageSize = (int) $request->integer('pageSize', 10);
        $page = (int) $request->integer('page', 1);
        $search = trim((string) $request->get('search', ''));

        $query = Capital::query();
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('agencia', 'like', "%$search%")
                  ->orWhere('registrado_por', 'like', "%$search%");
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
            'agencia' => 'required|string|min:2',
            'saldo' => 'required|numeric|min:0.01',
            'registrado_por' => 'nullable|string',
        ]);

        if (!isset($data['registrado_por']) || $data['registrado_por'] === '') {
            $data['registrado_por'] = 'admin';
        }

        $capital = Capital::create($data);
        return response()->json($capital, 201);
    }

    public function update(Request $request, Capital $capital)
    {
        $data = $request->validate([
            'agencia' => 'required|string|min:2',
            'saldo' => 'required|numeric|min:0.01',
            'registrado_por' => 'nullable|string',
        ]);
        if (!isset($data['registrado_por'])) {
            $data['registrado_por'] = $capital->registrado_por ?? 'admin';
        }
        $capital->update($data);
        return response()->json($capital);
    }

    public function destroy(Capital $capital)
    {
        $capital->delete();
        return response()->json(['deleted' => true]);
    }

    public function available()
    {
        $totalAportes = (float) (Aporte::query()->sum('monto') ?? 0);
        $totalCapital = (float) (Capital::query()->sum('saldo') ?? 0);
        $available = $totalAportes - $totalCapital;
        return response()->json([
            'aportes' => $totalAportes,
            'capital' => $totalCapital,
            'available' => $available,
        ]);
    }
}
