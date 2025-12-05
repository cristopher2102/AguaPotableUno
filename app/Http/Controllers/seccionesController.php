<?php

namespace App\Http\Controllers;

use App\Models\Secciones;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class seccionesController extends Controller
{
    public function index(Request $request)
{
    $search = trim($request->input('search'));
    $query = set(Secciones);

    if (!empty($search)) {
        $query->whereHas('persona', function ($q) use ($search) {
            $q->where(DB::raw("CONCAT(nombre, ' ', ap_paterno, ' ', COALESCE(ap_materno, ''))"), 'LIKE', "%{$search}%")
              ->orWhere('nombre', 'LIKE', "%{$search}%")
              ->orWhere('ap_paterno', 'LIKE', "%{$search}%")
              ->orWhere('ap_materno', 'LIKE', "%{$search}%");
        });
    }

    $clientes = $query
        ->orderBy('idCliente', 'desc')
        ->paginate(6)
        ->appends($request->query());

    return view('Secciones', compact('secciones', 'search'));
}
}
