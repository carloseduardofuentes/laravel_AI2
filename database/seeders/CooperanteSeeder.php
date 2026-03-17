<?php

namespace Database\Seeders;

use App\Models\Cooperante;
use Illuminate\Database\Seeder;

class CooperanteSeeder extends Seeder
{
    public function run(): void
    {
        $cooperantes = [
            ['nombre' => 'UNESCO', 'email' => 'contacto@unesco.org', 'telefono' => '+1-555-0101', 'direccion' => 'París, Francia', 'activo' => true],
            ['nombre' => 'Banco Mundial', 'email' => 'info@worldbank.org', 'telefono' => '+1-555-0102', 'direccion' => 'Washington D.C., USA', 'activo' => true],
            ['nombre' => 'FAO', 'email' => 'programas@fao.org', 'telefono' => '+1-555-0103', 'direccion' => 'Roma, Italia', 'activo' => true],
            ['nombre' => 'UNICEF', 'email' => 'help@unicef.org', 'telefono' => '+1-555-0104', 'direccion' => 'Nueva York, USA', 'activo' => true],
            ['nombre' => 'OMS', 'email' => 'oficina@who.int', 'telefono' => '+1-555-0105', 'direccion' => 'Ginebra, Suiza', 'activo' => true],
            ['nombre' => 'PNUD', 'email' => 'centro@undp.org', 'telefono' => '+1-555-0106', 'direccion' => 'Nueva York, USA', 'activo' => true],
            ['nombre' => 'OIM', 'email' => 'migracion@iom.int', 'telefono' => '+1-555-0107', 'direccion' => 'Ginebra, Suiza', 'activo' => true],
            ['nombre' => 'ACNUR', 'email' => 'refugees@unhcr.org', 'telefono' => '+1-555-0108', 'direccion' => 'Ginebra, Suiza', 'activo' => true],
            ['nombre' => 'USAID', 'email' => 'dev@usaid.gov', 'telefono' => '+1-555-0109', 'direccion' => 'Washington D.C., USA', 'activo' => true],
            ['nombre' => 'JICA', 'email' => 'coop@jica.go.jp', 'telefono' => '+1-555-0110', 'direccion' => 'Tokio, Japón', 'activo' => true],
        ];

        foreach ($cooperantes as $cooperante) {
            Cooperante::create($cooperante);
        }
    }
}