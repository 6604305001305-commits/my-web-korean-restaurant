<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Table;

class TableSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 1; $i <= 20; $i++) {
            Table::create([
                'table_number' => 'T' . str_pad($i, 3, '0', STR_PAD_LEFT),
                'seats' => $i <= 10 ? 4 : ($i <= 15 ? 6 : 8),
                'qr_code' => 'QR-TABLE-' . str_pad($i, 3, '0', STR_PAD_LEFT),
                'status' => 'available',
                'is_active' => true,
            ]);
        }
    }
}