<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        DB::table('promociones')->insert([
            [
                'titulo' => '2x1 en playeras',
                'texto' => 'Válido este fin de semana.',
                'fecha' => '2026-12-05',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'titulo' => 'Rebajas de invierno',
                'texto' => 'Hasta 40% en chamarras.',
                'fecha' => '2026-12-10',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        DB::table('clientes')->insert([
            [
                'nombre' => 'Ana Martínez',
                'correo' => 'ana@correo.com',
                'telefono' => '9711234567',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nombre' => 'Luis Hernández',
                'correo' => 'luis@correo.com',
                'telefono' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        DB::table('prendas')->insert([
            [
                'sku' => 'PL-001',
                'nombre' => 'Playera básica',
                'categoria' => 'Playeras',
                'talla' => 'M',
                'color' => 'Blanco',
                'precio' => 199.00,
                'stock' => 20,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'sku' => 'JN-001',
                'nombre' => 'Jeans slim',
                'categoria' => 'Pantalones',
                'talla' => '32',
                'color' => 'Azul',
                'precio' => 599.90,
                'stock' => 10,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'sku' => 'CH-001',
                'nombre' => 'Chamarra de mezclilla',
                'categoria' => 'Chamarras',
                'talla' => 'L',
                'color' => 'Azul',
                'precio' => 899.00,
                'stock' => 3,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'sku' => 'VE-001',
                'nombre' => 'Vestido floral',
                'categoria' => 'Vestidos',
                'talla' => 'S',
                'color' => 'Rojo',
                'precio' => 749.00,
                'stock' => 0,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}