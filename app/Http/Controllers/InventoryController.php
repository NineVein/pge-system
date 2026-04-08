<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Stock;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\InventoryImport;

class InventoryController extends Controller
{
    /**
     * Menampilkan daftar inventory dengan fitur search dan pagination
     * Hanya Operator & Supervisor yang idealnya bisa melihat detail lengkap
     */
    public function index(Request $request)
    {
        $search = $request->search;

        // Ambil Data Stok dengan Relasinya + Fitur Search (Clean Code)
        $stocks = Stock::with(['material', 'location'])
            ->when($search, function($query) use ($search) {
                $query->whereHas('material', function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('kimap', 'like', "%{$search}%");
                });
            })
            ->paginate(10);

        return view('inventory.index', compact('stocks', 'search'));
    }

    /**
     * Import data Inventory dari file Excel
     */
    public function importExcel(Request $request)
    {
        $request->validate([
            'file_excel' => 'required|mimes:xlsx,xls,csv'
        ]);

        try {
            Excel::import(new InventoryImport, $request->file('file_excel'));
            
            return back()->with('success', 'Data Inventory Berhasil Diimport!');
            
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan format Excel: ' . $e->getMessage());
        }
    }
}