<?php
//app/Http/Controllers/ClienteController.php
namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    public function index()
    {
        $clientes = Cliente::all();
        return view('UsuarioCliente', compact('clientes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre'    => 'required|string|max:20',
            'apaterno'  => 'required|string|max:20',
            'amaterno'  => 'required|string|max:20',
            'correo'    => 'required|email|max:50',
            'telefono'  => 'required|numeric',
        ]);

        Cliente::create($request->all());

        return redirect()->route('clientes.index')
                         ->with('success', 'Cliente registrado correctamente.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nombre'    => 'required|string|max:20',
            'apaterno'  => 'required|string|max:20',
            'amaterno'  => 'required|string|max:20',
            'correo'    => 'required|email|max:50',
            'telefono'  => 'required|numeric',
        ]);

        $cliente = Cliente::findOrFail($id);
        $cliente->update($request->all());

        return redirect()->route('clientes.index')
                         ->with('success', 'Cliente actualizado correctamente.');
    }

    public function destroy($id)
    {
        $cliente = Cliente::findOrFail($id);
        $cliente->delete();

        return redirect()->route('clientes.index')
                         ->with('success', 'Cliente eliminado correctamente.');
    }
}
