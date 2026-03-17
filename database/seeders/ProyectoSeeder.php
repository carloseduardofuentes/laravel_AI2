<?php

namespace Database\Seeders;

use App\Models\Proyecto;
use Illuminate\Database\Seeder;

class ProyectoSeeder extends Seeder
{
    public function run(): void
    {
        $proyectos = [
            ['nombre' => 'Educación para Todos', 'descripcion' => 'Programa de alfabetización y educación básica', 'activo' => true],
            ['nombre' => 'Agua Potable Rural', 'descripcion' => 'Construcción de pozos y sistemas de agua', 'activo' => true],
            ['nombre' => 'Seguridad Alimentaria', 'descripcion' => 'Programa de ayuda alimentaria para familias vulnerables', 'activo' => true],
            ['nombre' => 'Salud Comunitaria', 'descripcion' => 'Centros de salud móviles y campañas de vacunación', 'activo' => true],
            ['nombre' => 'Medio Ambiente', 'descripcion' => 'Reforestación y conservación de ecosistemas', 'activo' => true],
            ['nombre' => 'Infraestructura Vial', 'descripcion' => 'Construcción de carreteras y puentes rurales', 'activo' => true],
            ['nombre' => 'Emprendedurismo Social', 'descripcion' => 'Apoyo a pequeños negocios y cooperativas', 'activo' => true],
            ['nombre' => 'Technología para escuelas', 'descripcion' => 'Equipos de cómputo y conectividad para instituciones educativas', 'activo' => true],
            ['nombre' => 'Vivienda Social', 'descripcion' => 'Construcción de casas para familias de bajos recursos', 'activo' => true],
            ['nombre' => 'Gestión de Desastres', 'descripcion' => 'Prevención y respuesta ante emergencias naturales', 'activo' => true],
        ];

        foreach ($proyectos as $proyecto) {
            Proyecto::create($proyecto);
        }
    }
}