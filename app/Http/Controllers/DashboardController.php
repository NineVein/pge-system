<?php

namespace App\Http\Controllers;

use App\Models\Material;
use App\Models\Stock;
use App\Models\Location;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Mengambil data untuk Card Dashboard
        $totalStock = Stock::sum('qty');
        $totalMaterialTypes = Material::count();
        $totalLocations = Location::count();
        
        // Cek stok yang berada di bawah atau sama dengan min_stock
        $lowStockMaterials = Material::whereHas('stocks', function($query) {
            $query->selectRaw('SUM(qty) as total_qty')->havingRaw('total_qty <= materials.min_stock');
        })->count();

        return view('dashboard', compact('totalStock', 'totalMaterialTypes', 'totalLocations', 'lowStockMaterials'));
    }
}