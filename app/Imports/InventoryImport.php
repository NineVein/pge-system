<?php

namespace App\Imports;

use App\Models\Material;
use App\Models\Location;
use App\Models\Stock;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class InventoryImport implements ToCollection, WithHeadingRow
{
    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            // 1. Cek atau Buat Lokasi
            $location = Location::firstOrCreate(
                ['code' => $row['kode_lokasi']],
                ['name' => 'Area ' . $row['kode_lokasi']] // Default nama jika baru
            );

            // 2. Cek atau Buat Material
            $material = Material::firstOrCreate(
                ['kimap' => $row['kimap']],
                [
                    'name' => $row['nama_material'],
                    'unit' => $row['satuan'],
                    'min_stock' => $row['stok_minimum'] ?? 5
                ]
            );

            // 3. Tambah / Update Stok
            $stock = Stock::where('material_id', $material->id)
                          ->where('location_id', $location->id)
                          ->first();

            if ($stock) {
                $stock->increment('qty', $row['qty']);
            } else {
                Stock::create([
                    'material_id' => $material->id,
                    'location_id' => $location->id,
                    'qty' => $row['qty']
                ]);
            }
        }
    }
}