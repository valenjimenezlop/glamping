<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cliente;
use App\Models\Reserva;

class ReservaController extends Controller
{
    //Listar reservas
    public function index(){
        //Join para las reservas
        $reservas = Reserva::join('clientes', 'reservas.cliente_id', '=', 'clientes.id')
            ->select('reservas.*', 'clientes.nombre as nombre_cliente')
            ->orderBy('reservas.id', 'desc')
            ->get();
        
        return view('reservas.index', compact('reservas'));
    }

    //Mostrar formulario
    public function create(){
        $clientes = Cliente::all();
        return view('reservas.create', compact('clientes'));
    }

    // Guardar reserva
    public function store(Request $request)
    {
        // Validación
        $request->validate([
            'cliente_id' => 'required',
            'fecha_ingreso' => 'required|date',
            'fecha_salida' => 'required|date|after:fecha_ingreso',
            'tipo_glamping' => 'required',
            'estado' => 'required',
        ]);
        
        // Crear reserva
        Reserva::create([
            'cliente_id' => $request->cliente_id,
            'fecha_ingreso' => $request->fecha_ingreso,
            'fecha_salida' => $request->fecha_salida,
            'tipo_glamping' => $request->tipo_glamping,
            'estado' => $request->estado,
        ]);
        
        return redirect('/reservas')->with('success', 'Reserva creada correctamente');
    }

    // Mostrar formulario de edición
    public function edit($id)
    {
        $reserva = Reserva::find($id);
        return view('reservas.edit', compact('reserva'));
    }
    
    // Actualizar reserva
    public function update(Request $request, $id)
    {
        $reserva = Reserva::find($id);
        
        $request->validate([
            'estado' => 'required',
        ]);
        
        $reserva->estado = $request->estado;
        $reserva->save();
        
        return redirect('/reservas')->with('success', 'Reserva actualizada correctamente');
    }
    
    // Eliminar reserva
    public function destroy($id)
    {
        $reserva = Reserva::find($id);
        $reserva->delete();
        
        return redirect('/reservas')->with('success', 'Reserva eliminada correctamente');
    }
}
