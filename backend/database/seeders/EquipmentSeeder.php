<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/** Add sample inventory without overwriting an existing row with the same code. */
final class EquipmentSeeder extends Seeder
{
    public function run(): void
    {
        $columns = ['codigo', 'cliente', 'tipo', 'estado', 'fecha_entrega'];
        $equipment = [
            ['EQ001', 'Andes Digital', 'Laptop', 'En alquiler', '2026-11-18'],
            ['EQ002', 'Nexo Studio', 'Monitor', 'Disponible', '2026-11-20'],
            ['EQ-A12', 'Vértice Labs', 'Laptop', 'En alquiler', '2026-11-21'],
            ['EQ-A18', 'Andes Digital', 'Proyector', 'Mantenimiento', '2026-11-24'],
            ['LT-104', 'Cumbre Creativa', 'Laptop', 'En alquiler', '2026-11-25'],
            ['MN-205', 'Vértice Labs', 'Monitor', 'Disponible', '2026-11-26'],
            ['TB-031', 'Nexo Studio', 'Tablet', 'En alquiler', '2026-11-28'],
            ['PR-220', 'Delta Sistemas', 'Proyector', 'Disponible', '2026-12-01'],
            ['DT-408', 'Delta Sistemas', 'PC de escritorio', 'En alquiler', '2026-12-03'],
            ['LT-315', 'Cumbre Creativa', 'Laptop', 'Mantenimiento', '2026-12-04'],
            ['MN-312', 'Andes Digital', 'Monitor', 'Devuelto', '2026-12-07'],
            ['TB-044', 'Vértice Labs', 'Tablet', 'Devuelto', '2026-12-09'],
        ];

        DB::table('equipos')->insertOrIgnore(
            array_map(fn (array $row) => array_combine($columns, $row), $equipment),
        );
    }
}
