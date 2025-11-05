<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cliente;

class ClienteController extends Controller
{
    /**
     * Mostrar el formulario de creación de clientes
     */
    public function create()
    {
        return view('clientes.create');
    }

    /**
     * Guardar un nuevo cliente en la base de datos
     */
    public function store(Request $request)
    {
        // Validar datos
        $request->validate([
            'nombre' => 'required|string|max:255',
            'segundo_nombre' => 'nullable|string|max:255',
            'apellido_paterno' => 'required|string|max:255',
            'apellido_materno' => 'required|string|max:255',
            'numero_servicio' => 'required|unique:clientes,numero_servicio',
            'numero_toma' => 'required|unique:clientes,numero_toma',
            'calle' => 'required|string|max:255',
            'numero_exterior' => 'required|string|max:255',
            'telefono' => 'required|string|max:20',
            'correo' => 'nullable|email|max:255',
            'calle_1' => 'required|string|max:255',
            'calle_2' => 'required|string|max:255',
        ]);

        // Crear cliente
        Cliente::create($request->all());

        // Redirigir con mensaje de éxito
        return redirect()->route('clientes.create')->with('success', 'Cliente registrado correctamente.');
    }
}
