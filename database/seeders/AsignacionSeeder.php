<?php

namespace Database\Seeders;

use App\Models\Asignacion;
use Illuminate\Database\Seeder;

class AsignacionSeeder extends Seeder
{
    public function run(): void
    {
        $asignaciones = [
            ['cooperante_id' => 1, 'proyecto_id' => 1, 'fecha_asignacion' => '2025-01-15', 'monto' => 50000.00, 'notas' => 'Primera tranche del proyecto'],
            ['cooperante_id' => 2, 'proyecto_id' => 2, 'fecha_asignacion' => '2025-02-10', 'monto' => 75000.00, 'notas' => 'Fondos para infraestructura'],
            ['cooperante_id' => 3, 'proyecto_id' => 3, 'fecha_asignacion' => '2025-03-05', 'monto' => 45000.00, 'notas' => 'Ayuda alimentaria'],
            ['cooperante_id' => 4, 'proyecto_id' => 4, 'fecha_asignacion' => '2025-03-20', 'monto' => 60000.00, 'notas' => 'Programa de salud'],
            ['cooperante_id' => 5, 'proyecto_id' => 5, 'fecha_asignacion' => '2025-04-12', 'monto' => 35000.00, 'notas' => 'Proyecto ambiental'],
            ['cooperante_id' => 6, 'proyecto_id' => 6, 'fecha_asignacion' => '2025-05-01', 'monto' => 80000.00, 'notas' => 'Infraestructura vial'],
            ['cooperante_id' => 1, 'proyecto_id' => 7, 'fecha_asignacion' => '2025-05-18', 'monto' => 25000.00, 'notas' => 'Apoyo a cooperativas'],
            ['cooperante_id' => 7, 'proyecto_id' => 8, 'fecha_asignacion' => '2025-06-10', 'monto' => 40000.00, 'notas' => 'Tecnología educativa'],
            ['cooperante_id' => 8, 'proyecto_id' => 9, 'fecha_asignacion' => '2025-07-05', 'monto' => 90000.00, 'notas' => 'Vivienda social'],
            ['cooperante_id' => 9, 'proyecto_id' => 10, 'fecha_asignacion' => '2025-08-20', 'monto' => 55000.00, 'notas' => 'Gestión de riesgos'],
        ];

        foreach ($asignaciones as $asignacion) {
            Asignacion::create($asignacion);
        }
    }
}