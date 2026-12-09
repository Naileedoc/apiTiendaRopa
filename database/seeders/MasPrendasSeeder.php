<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/** Agrega más ropa al catálogo. Si un SKU ya existe, no lo cambia ni lo repite. */
class MasPrendasSeeder extends Seeder
{
    public function run(): void
    {
        // sku, nombre, categoría, talla, color, precio, stock
        $prendas = [
            ['PL-002', 'Playera oversize', 'Playeras', 'G', 'Negro', 249, 15],
            ['PL-003', 'Playera entallada', 'Playeras', 'CH', 'Rosa', 229, 12],
            ['PL-004', 'Playera deportiva', 'Playeras', 'M', 'Verde', 279, 10],
            ['BL-001', 'Blusa de lino', 'Blusas', 'M', 'Beige', 349, 8],
            ['BL-002', 'Blusa elegante', 'Blusas', 'CH', 'Lila', 399, 9],
            ['VE-002', 'Vestido de noche', 'Vestidos', 'M', 'Negro', 899, 4],
            ['VE-003', 'Vestido de verano', 'Vestidos', 'CH', 'Amarillo', 549, 7],
            ['FA-001', 'Falda plisada', 'Faldas', 'M', 'Rosa', 379, 8],
            ['FA-002', 'Falda de mezclilla', 'Faldas', 'CH', 'Azul', 429, 6],
            ['PA-001', 'Pantalón cargo', 'Pantalones', '32', 'Verde', 649, 9],
            ['PA-002', 'Pantalón de vestir', 'Pantalones', '30', 'Negro', 699, 7],
            ['SH-001', 'Short de mezclilla', 'Shorts', '30', 'Azul', 329, 11],
            ['SH-002', 'Short deportivo', 'Shorts', 'M', 'Gris', 259, 14],
            ['CH-002', 'Chamarra de piel sintética', 'Chamarras', 'M', 'Negro', 1199, 5],
            ['CH-003', 'Chamarra ligera', 'Chamarras', 'G', 'Verde', 799, 6],
            ['SU-001', 'Sudadera con gorro', 'Sudaderas', 'G', 'Gris', 599, 10],
            ['SU-002', 'Sudadera básica', 'Sudaderas', 'M', 'Lila', 499, 12],
            ['AC-001', 'Bolsa de mano', 'Accesorios', 'Única', 'Café', 459, 6],
            ['AC-002', 'Bolsa de tela', 'Accesorios', 'Única', 'Beige', 199, 20],
        ];

        foreach ($prendas as [$sku, $nombre, $categoria, $talla, $color, $precio, $stock]) {
            DB::table('prendas')->insertOrIgnore([
                'sku' => $sku,
                'nombre' => $nombre,
                'categoria' => $categoria,
                'talla' => $talla,
                'color' => $color,
                'precio' => $precio,
                'stock' => $stock,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
