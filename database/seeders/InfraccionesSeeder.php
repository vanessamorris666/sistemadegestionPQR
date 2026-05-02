<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Infraccion;

class InfraccionesSeeder extends Seeder
{
    public function run(): void
    {
        $infracciones = [
            ['codigo' => 'C01', 'descripcion' => 'Estacionar en sitio prohibido', 'monto_base' => 150000],
            ['codigo' => 'C02', 'descripcion' => 'Exceso de velocidad (10-30 km/h sobre el límite)', 'monto_base' => 250000],
            ['codigo' => 'C03', 'descripcion' => 'Exceso de velocidad (más de 30 km/h sobre el límite)', 'monto_base' => 500000],
            ['codigo' => 'C04', 'descripcion' => 'Conducir sin licencia de conducción', 'monto_base' => 350000],
            ['codigo' => 'C05', 'descripcion' => 'No usar cinturón de seguridad', 'monto_base' => 80000],
            ['codigo' => 'C06', 'descripcion' => 'Usar teléfono celular mientras conduce', 'monto_base' => 200000],
            ['codigo' => 'C07', 'descripcion' => 'Pasar semáforo en rojo', 'monto_base' => 450000],
            ['codigo' => 'C08', 'descripcion' => 'Conducir en estado de embriaguez', 'monto_base' => 1200000],
        ];

        foreach ($infracciones as $infraccion) {
            Infraccion::create($infraccion);
        }
    }
}