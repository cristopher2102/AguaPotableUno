<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Persona;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;   // <-- IMPORTANTE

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
        // 1) Validaciones de formato + CURP única
        $request->validate([
            'nombre'      => 'required|string|max:25',
            'ap_paterno'  => 'required|string|max:25',
            'ap_materno'  => 'nullable|string|max:25',
            'telefono'    => 'nullable|string|max:15',
            'email'       => 'nullable|email|max:50',
            'calle'       => 'nullable|string|max:100',
            'num_casa'    => 'nullable|string|max:10',
            // CURP opcional, pero si la escriben debe tener 18 caracteres y ser única en persona
            'curp'        => 'nullable|string|size:18|unique:persona,curp',
            'ine'         => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ], [
            // 👇 Mensajes personalizados
            'curp.size'   => 'La CURP debe tener exactamente 18 caracteres.',
            'curp.unique' => 'Ya existe una persona registrada con esa CURP.',
            'ine.mimes'   => 'El archivo de INE debe ser JPG, JPEG, PNG o PDF.',
            'ine.max'     => 'El archivo de INE no debe superar los 2 MB.',
        ]);

        // 2) Validar que NO exista el mismo nombre completo
        $existeNombreCompleto = Persona::where('nombre', $request->nombre)
            ->where('ap_paterno', $request->ap_paterno)
            ->where('ap_materno', $request->ap_materno)
            ->exists();

        if ($existeNombreCompleto) {
            return back()
                ->withErrors(['nombre' => 'Ya existe un cliente con ese nombre completo.'])
                ->withInput();
        }

        // 3) Si pasa las validaciones, guardamos todo en transacción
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
        // Necesitamos el cliente y su persona para la validación de CURP y nombre completo
        $cliente = Cliente::with('persona')->findOrFail($id);
        $persona = $cliente->persona;

        // 1) Validaciones de formato + CURP única (ignorando la de esta misma persona)
        $request->validate([
            'nombre'      => 'required|string|max:25',
            'ap_paterno'  => 'required|string|max:25',
            'ap_materno'  => 'nullable|string|max:25',
            'telefono'    => 'nullable|string|max:15',
            'email'       => 'nullable|email|max:50',
            'calle'       => 'nullable|string|max:100',
            'num_casa'    => 'nullable|string|max:10',
            'curp'        => [
                'nullable',
                'string',
                'size:18',
                // ignora el registro actual de persona al validar
                Rule::unique('persona', 'curp')->ignore($persona->idPersona, 'idPersona'),
            ],
            'ine'         => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ], [
            // 👇 mismos mensajes personalizados que en store
            'curp.size'   => 'La CURP debe tener exactamente 18 caracteres.',
            'curp.unique' => 'Ya existe una persona registrada con esa CURP.',
            'ine.mimes'   => 'El archivo de INE debe ser JPG, JPEG, PNG o PDF.',
            'ine.max'     => 'El archivo de INE no debe superar los 2 MB.',
        ]);

        // 2) Validar nombre completo único (ignorando a esta misma persona)
        $existeNombreCompleto = Persona::where('nombre', $request->nombre)
            ->where('ap_paterno', $request->ap_paterno)
            ->where('ap_materno', $request->ap_materno)
            ->where('idPersona', '!=', $persona->idPersona)
            ->exists();

        if ($existeNombreCompleto) {
            return back()
                ->withErrors(['nombre' => 'Ya existe un cliente con ese nombre completo.'])
                ->withInput();
        }

        // 3) Actualizar dentro de la transacción
        DB::transaction(function () use ($request, $cliente) {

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
        // Desactivar contratos activos
        foreach ($cliente->contratos as $contrato) {
            $contrato->activo = 0;
            $contrato->save();
        }

        // Desactivar al cliente
        $cliente->activo = 0;
        $cliente->save();
    });

    return redirect()
        ->route('usuario.cliente')
        ->with('success', 'Cliente inactivado correctamente.');
}

public function activar($id)
{
    $cliente = Cliente::with('contratos')->findOrFail($id);

    DB::transaction(function () use ($cliente) {
        // Activar cliente
        $cliente->activo = 1;
        $cliente->save();

        // Activar contratos (si quieres)
        foreach ($cliente->contratos as $contrato) {
            $contrato->activo = 1;
            $contrato->save();
        }
    });

    return redirect()
        ->route('usuario.cliente')
        ->with('success', 'Cliente activado correctamente.');
}


}