<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cliente;

class ClienteController extends Controller
{
    //Mostrar formulario de clientes
    public function create(){
        return view('clientes.create');
    }

    //Guardar cliente
    public function store(Request $request)
    {
        // Validación básica
        $request->validate([
            'nombre' => 'required',
            'correo' => 'required|email',
            'telefono' => 'required|numeric',
        ]);
        
        // Verificar si el correo ya existe
        $existe = Cliente::where('correo', $request->correo)->first();
        if ($existe) {
            return back()->with('error', 'El correo ya está registrado');
        }
        
        // Crear cliente
        Cliente::create([
            'nombre' => $request->nombre,
            'correo' => $request->correo,
            'telefono' => $request->telefono,
        ]);
        
        return redirect('/')->with('success', 'Cliente registrado correctamente');
    }
}
