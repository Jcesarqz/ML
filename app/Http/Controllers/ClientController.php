<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function list(Request $request)
    {
        $pageSize = (int) $request->integer('pageSize', 10);
        $page = (int) $request->integer('page', 1);
        $search = trim((string) $request->get('search', ''));
        $tipo = $request->get('tipo', 'Cliente');

        $query = Client::query()->where('tipo', $tipo);
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nombre', 'like', "%$search%")
                  ->orWhere('dni', 'like', "%$search%")
                  ->orWhere('telefono1', 'like', "%$search%")
                  ->orWhere('telefono2', 'like', "%$search%")
                  ->orWhere('email', 'like', "%$search%")
                  ->orWhere('sbs', 'like', "%$search%")
                  ->orWhere('estado', 'like', "%$search%");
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
            'tipo' => 'required|string',
            'nombre' => 'required|string',
            'apellido' => 'nullable|string',
            'dni' => 'nullable|string',
            'ruc' => 'nullable|string',
            'telefono1' => 'nullable|string',
            'telefono2' => 'nullable|string',
            'email' => 'nullable|email',
            'sexo' => 'nullable|string',
            'departamento' => 'nullable|string',
            'provincia' => 'nullable|string',
            'distrito' => 'nullable|string',
            'conyuge' => 'nullable|string',
            'direccion' => 'nullable|string',
            'referencia' => 'nullable|string',
            'sbs' => 'nullable|string',
            'ubicacion' => 'nullable|string',
            'estado' => 'required|string',
        ]);
        $c = Client::create($data);
        return response()->json($c, 201);
    }

    public function update(Request $request, Client $client)
    {
        $data = $request->validate([
            'tipo' => 'required|string',
            'nombre' => 'required|string',
            'apellido' => 'nullable|string',
            'dni' => 'nullable|string',
            'ruc' => 'nullable|string',
            'telefono1' => 'nullable|string',
            'telefono2' => 'nullable|string',
            'email' => 'nullable|email',
            'sexo' => 'nullable|string',
            'departamento' => 'nullable|string',
            'provincia' => 'nullable|string',
            'distrito' => 'nullable|string',
            'conyuge' => 'nullable|string',
            'direccion' => 'nullable|string',
            'referencia' => 'nullable|string',
            'sbs' => 'nullable|string',
            'ubicacion' => 'nullable|string',
            'estado' => 'required|string',
        ]);
        $client->update($data);
        return response()->json($client);
    }

    public function destroy(Client $client)
    {
        $client->delete();
        return response()->json(['deleted' => true]);
    }
}
