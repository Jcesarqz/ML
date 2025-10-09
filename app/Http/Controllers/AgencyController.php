<?php

namespace App\Http\Controllers;

use App\Models\Agency;
use Illuminate\Http\Request;

class AgencyController extends Controller
{
    public function options()
    {
        return response()->json(
            Agency::orderBy('agencia')->get(['id','agencia'])
        );
    }

    public function list(Request $request)
    {
        $pageSize = (int) $request->integer('pageSize', 10);
        $page = (int) $request->integer('page', 1);
        $search = trim((string) $request->get('search', ''));

        $query = Agency::query();
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('agencia', 'like', "%$search%")
                  ->orWhere('responsable', 'like', "%$search%")
                  ->orWhere('telefono', 'like', "%$search%")
                  ->orWhere('email', 'like', "%$search%");
            });
        }

        $total = $query->count();
        $items = $query->withSum(['capitals as capital_saldo' => function ($q) {
            // sum by relation defined on model using keys agencia->agencia
        }], 'saldo')
        ->orderByDesc('id')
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
            'agencia' => 'required|string|min:2|unique:agencies,agencia',
            'responsable' => 'required|string',
            'telefono' => 'nullable|string',
            'email' => 'nullable|email',
            'direccion' => 'nullable|string',
        ]);
        $agency = Agency::create($data);
        return response()->json($agency, 201);
    }

    public function update(Request $request, Agency $agency)
    {
        $data = $request->validate([
            'agencia' => 'required|string|min:2|unique:agencies,agencia,' . $agency->id,
            'responsable' => 'required|string',
            'telefono' => 'nullable|string',
            'email' => 'nullable|email',
            'direccion' => 'nullable|string',
        ]);
        $agency->update($data);
        return response()->json($agency);
    }

    public function destroy(Agency $agency)
    {
        $agency->delete();
        return response()->json(['deleted' => true]);
    }
}
