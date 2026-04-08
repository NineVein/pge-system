<?php

namespace App\Http\Controllers;

use App\Models\StockOpname;
use App\Models\StockOpnameDetail;
use App\Models\Stock;
use App\Services\PdfService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockOpnameController extends Controller
{
    protected $pdfService;

    public function __construct(PdfService $pdfService)
    {
        $this->pdfService = $pdfService;
    }

    public function index()
    {
        $opnames = StockOpname::with('creator', 'details.material', 'details.location')->latest()->get();
        return view('opname.index', compact('opnames'));
    }

    // OPERATOR: Membuat Draft Stok Opname
    public function store()
    {
        DB::transaction(function () {
            // 1. Buat Header Opname
            $opname = StockOpname::create([
                'period_start' => now(),
                'status' => 'draft',
                'created_by' => auth()->id()
            ]);

            // 2. Ambil Semua Stok Sistem (Snapshot)
            $stocks = Stock::all();
            foreach ($stocks as $stock) {
                StockOpnameDetail::create([
                    'stock_opname_id' => $opname->id,
                    'material_id' => $stock->material_id,
                    'location_id' => $stock->location_id,
                    'system_qty' => $stock->qty,
                    'status' => 'pending'
                ]);
            }
        });

        return back()->with('success', 'Draft Stok Opname Berhasil Dibuat. Silakan Input Fisik!');
    }

    // OPERATOR: Menyimpan Hasil Hitung Fisik
    public function submitFisik(Request $request, $id)
    {
        $opname = StockOpname::findOrFail($id);
        
        foreach ($request->fisik as $detail_id => $qty_fisik) {
            $detail = StockOpnameDetail::findOrFail($detail_id);
            $difference = $qty_fisik - $detail->system_qty;
            
            $status = ($difference == 0) ? 'match' : 'mismatch';

            $detail->update([
                'physical_qty' => $qty_fisik,
                'difference' => $difference,
                'status' => $status
            ]);

            // Jika mau auto-update stok sistem sesuai fisik, uncomment baris bawah:
            // Stock::where('material_id', $detail->material_id)->where('location_id', $detail->location_id)->update(['qty' => $qty_fisik]);
        }

        $opname->update([
            'status' => 'completed',
            'period_end' => now()
        ]);

        return back()->with('success', 'Stok Opname Selesai Disubmit!');
    }

    // SUPERVISOR / OPERATOR: Cetak Berita Acara
    public function exportPdf($id)
    {
        $opname = StockOpname::with(['details.material', 'details.location', 'creator'])->findOrFail($id);
        return $this->pdfService->generateBeritaAcara($opname);
    }
}