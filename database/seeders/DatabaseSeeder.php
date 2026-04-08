<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Location;
use App\Models\Material;
use App\Models\Stock;
use App\Models\Transaction;
use App\Models\StockOpname;
use App\Models\StockOpnameDetail;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. BUAT 3 ROLE USER
        $peminta = User::create(['name' => 'Budi Peminta', 'email' => 'peminta@pge.com', 'password' => Hash::make('password'), 'role' => 'peminta']);
        $supervisor = User::create(['name' => 'Agus Supervisor', 'email' => 'supervisor@pge.com', 'password' => Hash::make('password'), 'role' => 'supervisor']);
        $operator = User::create(['name' => 'Rina Operator', 'email' => 'operator@pge.com', 'password' => Hash::make('password'), 'role' => 'operator']);

        // 2. BUAT LOKASI & MATERIAL
        $loc1 = Location::create(['code' => 'RAK-AA', 'name' => 'Area Sparepart A', 'svg_coordinates' => 'rak-aa']);
        $loc2 = Location::create(['code' => 'RAK-AB', 'name' => 'Area Sparepart B', 'svg_coordinates' => 'rak-ab']);
        
        $mat1 = Material::create(['kimap' => 'KMP-001', 'name' => 'Pipa Baja 4 Inch', 'unit' => 'Btg', 'min_stock' => 10]);
        $mat2 = Material::create(['kimap' => 'KMP-002', 'name' => 'Valve 2 Inch High Pressure', 'unit' => 'Pcs', 'min_stock' => 5]);

        // 3. BUAT STOK BARANG
        Stock::create(['material_id' => $mat1->id, 'location_id' => $loc1->id, 'qty' => 50]);
        Stock::create(['material_id' => $mat2->id, 'location_id' => $loc2->id, 'qty' => 3]); // Sengaja kurang dari min_stock (5) untuk alert merah

        // 4. BUAT DUMMY TRANSAKSI (Menjawab Peringatan "Transaction Unused")
        Transaction::create([
            'material_id' => $mat1->id,
            'location_id' => $loc1->id,
            'user_id' => $operator->id,
            'type' => 'IN',
            'qty' => 50,
            'transaction_date' => now()->subDays(2)
        ]);

        Transaction::create([
            'material_id' => $mat2->id,
            'location_id' => $loc2->id,
            'user_id' => $operator->id,
            'type' => 'IN',
            'qty' => 3,
            'transaction_date' => now()->subDays(1)
        ]);

        // 5. BUAT DUMMY STOK OPNAME (Menjawab Peringatan "Opname lack samples")
        $opname = StockOpname::create([
            'period_start' => now()->subDays(1),
            'period_end' => now()->subHours(5),
            'status' => 'completed',
            'created_by' => $operator->id
        ]);

        // Detail Opname (Sesuai)
        StockOpnameDetail::create([
            'stock_opname_id' => $opname->id,
            'material_id' => $mat1->id,
            'location_id' => $loc1->id,
            'system_qty' => 50,
            'physical_qty' => 50,
            'difference' => 0,
            'status' => 'match'
        ]);

        // Detail Opname (Selisih/Mismatch)
        StockOpnameDetail::create([
            'stock_opname_id' => $opname->id,
            'material_id' => $mat2->id,
            'location_id' => $loc2->id,
            'system_qty' => 3,
            'physical_qty' => 2, // Asumsi hilang 1
            'difference' => -1,
            'status' => 'mismatch'
        ]);
    }
}