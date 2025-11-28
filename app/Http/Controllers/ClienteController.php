<?php
// app/Http/Controllers/ClienteController.php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Persona;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ClienteController extends Controller
{
    /**
     * Listado de clientes (vista UsuarioCliente.blade.php)
     */
    public function index()
    {
        // Cargamos cliente + persona + contratos (puede haber varios)
        $clientes = Cliente::with([
            'persona',
            'contratos' => function ($q) {
                // Si quieres solo contratos activos:
                $q->where('activo', 1);
            },
        ])->get();

        return view('clientes.UsuarioCliente', compact('clientes'));
    }

    /**
     * Guardar un nuevo cliente (desde modal "Nuevo cliente")
     * Aquí solo creamos PERSONA + CLIENTE.
     * El contrato se manejará en otro módulo porque necesita idToma, etc.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre'      => 'required|string|max:25',
            'ap_paterno'  => 'required|string|max:25',
            'ap_materno'  => 'nullable|string|max:25',
            'telefono'    => 'nullable|string|max:15',
            'email'       => 'nullable|email|max:50',
        ]);

        DB::transaction(function () use ($request) {
            // 1) Crear persona
            $persona = Persona::create([
                'nombre'      => $request->nombre,
                'ap_paterno'  => $request->ap_paterno,
                'ap_materno'  => $request->ap_materno,
                'telefono'    => $request->telefono,
                'email'       => $request->email,
            ]);

            // 2) Crear cliente ligado a esa persona
            Cliente::create([
                'idPersona' => $persona->idPersona,
                'ine_path'  => null, // luego lo puedes actualizar al subir la INE
            ]);
        });

        return redirect()
            ->route('usuario.cliente')
            ->with('success', 'Cliente registrado correctamente.');
    }

    /**
     * Actualizar datos del cliente (realmente actualiza la PERSONA)
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nombre'      => 'required|string|max:25',
            'ap_paterno'  => 'required|string|max:25',
            'ap_materno'  => 'nullable|string|max:25',
            'telefono'    => 'nullable|string|max:15',
            'email'       => 'nullable|email|max:50',
        ]);

        DB::transaction(function () use ($request, $id) {
            // Cliente con su persona
            $cliente = Cliente::with('persona')->findOrFail($id);

            // Actualizar persona
            $cliente->persona->update([
                'nombre'      => $request->nombre,
                'ap_paterno'  => $request->ap_paterno,
                'ap_materno'  => $request->ap_materno,
                'telefono'    => $request->telefono,
                'email'       => $request->email,
            ]);
        });

        return redirect()
            ->route('usuario.cliente')
            ->with('success', 'Cliente actualizado correctamente.');
    }

    /**
     * "Inactivar" cliente:
     * aquí no borramos nada físico, solo ponemos activos = 0 en sus contratos
     */
    public function destroy($id)
    {
        $cliente = Cliente::with('contratos')->findOrFail($id);

        DB::transaction(function () use ($cliente) {
            foreach ($cliente->contratos as $contrato) {
                $contrato->activo = 0;
                $contrato->save();
            }
        });

        return redirect()
            ->route('usuario.cliente')
            ->with('success', 'Cliente inactivado correctamente.');
    }
}
