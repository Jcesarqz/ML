<?php

namespace App\Http\Controllers;

use App\Models\Solicitud;
use Illuminate\Http\Request;

class RequestController extends Controller
{
    public function create()
    {
        return view('requests.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'tipo' => 'required|string',
            'fecha' => 'required|date',
            'modalidad' => 'required|string',
            'titular' => 'required|array',
            'prestamo' => 'required|array',
            'fiador' => 'nullable|array',
        ]);

        $sol = Solicitud::create([
            'tipo' => $data['tipo'],
            'fecha' => $data['fecha'],
            'modalidad' => $data['modalidad'],
            'titular' => $data['titular'],
            'prestamo' => $data['prestamo'],
            'fiador' => $data['fiador'] ?? null,
            'estado' => 'Pendiente',
        ]);

        return response()->json(['ok' => true, 'id' => $sol->id]);
    }
}

