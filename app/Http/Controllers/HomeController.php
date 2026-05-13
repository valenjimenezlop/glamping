<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cliente;
use App\Models\Reserva;

class HomeController extends Controller
{
    public function index(){

        //Obtener a todos los clientes
        $clientes = Cliente::all();

        //Obtener las reservas
        $reservas = Reserva::orderBy('id', 'desc')->limit(5)->get();

        //Retornar las vistas
        return view('home', compact('clientes', 'reservas'));
    }
}
