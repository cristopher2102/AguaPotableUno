<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Persona;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ClienteController extends Controller
{
    public function index()
    {
        $clientes = Cliente::with([
            'persona',
            'contratos' => function ($q) {
                $q->where('activo', 1);
            },
        ])->get();

        return view('clientes.UsuarioCliente', compact('clientes'));
    }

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

            $inePath = null;
            if ($request->hasFile('ine')) {
                $inePath = $request->file('ine')->store('ine', 'public');
            }

            Cliente::create([
                'idPersona' => $persona->idPersona,
                'ine_path'  => $inePath,
            ]);
        });

        return redirect()
            ->route('usuario.cliente')
            ->with('success', 'Cliente registrado correctamente.');
    }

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

            $cliente->persona->update([
                'nombre'     => $request->nombre,
                'ap_paterno' => $request->ap_paterno,
                'ap_materno' => $request->ap_materno,
                'telefono'   => $request->telefono,
                'email'      => $request->email,
                'calle'      => $request->calle,
                'num_casa'   => $request->num_casa,
                'curp'       => $request->curp,
            ]);

            if ($request->hasFile('ine')) {
                if ($cliente->ine_path) {
                    Storage::disk('public')->delete($cliente->ine_path);
                }
                $cliente->ine_path = $request->file('ine')->store('ine', 'public');
                $cliente->save();
            }
        });

        return redirect()
            ->route('usuario.cliente')
            ->with('success', 'Cliente actualizado correctamente.');
    }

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
