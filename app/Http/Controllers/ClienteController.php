<?php
// app/Http/Controllers/ClienteController.php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Persona;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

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
        'calle'       => 'nullable|string|max:100',
        'num_casa'    => 'nullable|string|max:10',
        'curp'        => 'nullable|string|max:18',
        'ine'         => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
    ]);

    DB::transaction(function () use ($request) {
        // 1) Crear persona
        $persona = Persona::create([
            'nombre'      => $request->nombre,
            'ap_paterno'  => $request->ap_paterno,
            'ap_materno'  => $request->ap_materno,
            'telefono'    => $request->telefono,
            'email'       => $request->email,
            'calle'       => $request->calle,
            'num_casa'    => $request->num_casa,
            'curp'        => $request->curp,
        ]);

        // 2) Guardar INE si viene archivo
        $inePath = null;
        if ($request->hasFile('ine')) {
            // se guarda en storage/app/public/ine
            $inePath = $request->file('ine')->store('ine', 'public');
        }

        // 3) Crear cliente ligado a persona
        Cliente::create([
            'idPersona' => $persona->idPersona,
            'ine_path'  => $inePath,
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
        'calle'       => 'nullable|string|max:100',
        'num_casa'    => 'nullable|string|max:10',
        'curp'        => 'nullable|string|max:18',
        'ine'         => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
    ]);

    DB::transaction(function () use ($request, $id) {
        $cliente = Cliente::with('persona')->findOrFail($id);

        // Actualizar persona
        $cliente->persona->update([
            'nombre'      => $request->nombre,
            'ap_paterno'  => $request->ap_paterno,
            'ap_materno'  => $request->ap_materno,
            'telefono'    => $request->telefono,
            'email'       => $request->email,
            'calle'       => $request->calle,
            'num_casa'    => $request->num_casa,
            'curp'        => $request->curp,
        ]);

        // Actualizar INE si se envía nuevo archivo
        if ($request->hasFile('ine')) {
            // borrar archivo anterior si existía
            if ($cliente->ine_path) {
                Storage::disk('public')->delete($cliente->ine_path);
            }

            $inePath = $request->file('ine')->store('ine', 'public');
            $cliente->ine_path = $inePath;
            $cliente->save();
        }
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
