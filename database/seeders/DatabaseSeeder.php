<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Cliente;
use App\Models\Reserva;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Creamos algunos clientes
        Cliente::create([
            'nombre' => 'Valentina',
            'correo' => 'valen@gmail.com',
            'telefono' => 311559,
        ]);
        
        Cliente::create([
            'nombre' => 'Camila',
            'correo' => 'lore@gmail.com',
            'telefono' => 31025,
        ]);
        
        Cliente::create([
            'nombre' => 'Amalia',
            'correo' => 'amalia@gmail.com',
            'telefono' => 310403,
        ]);
        
        // Creamos algunas reservas
        Reserva::create([
            'cliente_id' => 1,
            'fecha_ingreso' => '2025-10-22',
            'fecha_salida' => '2025-10-23',
            'tipo_glamping' => 'cabaña',
            'estado' => 'cancelada',
        ]);
        
        Reserva::create([
            'cliente_id' => 1,
            'fecha_ingreso' => '2025-10-22',
            'fecha_salida' => '2025-10-25',
            'tipo_glamping' => 'domo',
            'estado' => 'pendiente',
        ]);
        
        Reserva::create([
            'cliente_id' => 3,
            'fecha_ingreso' => '2025-10-23',
            'fecha_salida' => '2025-10-26',
            'tipo_glamping' => 'cabaña',
            'estado' => 'confirmada',
        ]);
    }
}