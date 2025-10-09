<?php

namespace App\Http\Controllers;

use App\Models\Collaborator;
use Illuminate\Http\Request;

class CollaboratorController extends Controller
{
    public function list(Request $request)
    {
        $pageSize = (int) $request->integer('pageSize', 10);
        $page = (int) $request->integer('page', 1);
        $search = trim((string) $request->get('search', ''));

        $query = Collaborator::query();
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('usuario', 'like', "%$search%")
                  ->orWhere('agencia', 'like', "%$search%")
                  ->orWhere('cargo', 'like', "%$search%")
                  ->orWhere('dni', 'like', "%$search%")
                  ->orWhere('telefono', 'like', "%$search%")
                  ->orWhere('email', 'like', "%$search%")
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
            'agencia' => 'required|string',
            'cargo' => 'required|string',
            'nombre' => 'required|string',
            'apellido' => 'required|string',
            'dni' => 'nullable|string',
            'ruc' => 'nullable|string',
            'telefono' => 'nullable|string',
            'email' => 'nullable|email',
            'sexo' => 'nullable|string',
            'direccion' => 'nullable|string',
            'referencia' => 'nullable|string',
            'estado' => 'required|string',
        ]);

        // usuario mostrado como "Nombre, Apellido"
        $data['usuario'] = $data['nombre'] . ', ' . $data['apellido'];

        if ($request->hasFile('perfil')) {
            $path = $request->file('perfil')->store('perfiles', 'public');
            $data['perfil'] = $path;
        }

        $rec = Collaborator::create($data);
        return response()->json($rec, 201);
    }

    public function update(Request $request, Collaborator $collaborator)
    {
        $data = $request->validate([
            'agencia' => 'required|string',
            'cargo' => 'required|string',
            'nombre' => 'required|string',
            'apellido' => 'required|string',
            'dni' => 'nullable|string',
            'ruc' => 'nullable|string',
            'telefono' => 'nullable|string',
            'email' => 'nullable|email',
            'sexo' => 'nullable|string',
            'direccion' => 'nullable|string',
            'referencia' => 'nullable|string',
            'estado' => 'required|string',
        ]);
        $data['usuario'] = $data['nombre'] . ', ' . $data['apellido'];
        if ($request->hasFile('perfil')) {
            $path = $request->file('perfil')->store('perfiles', 'public');
            $data['perfil'] = $path;
        }
        $collaborator->update($data);
        return response()->json($collaborator);
    }

    public function destroy(Collaborator $collaborator)
    {
        $collaborator->delete();
        return response()->json(['deleted' => true]);
    }
}
