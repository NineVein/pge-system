<?php

namespace App\Http\Controllers;

use App\Models\MaterialRequest;
use App\Models\RequestItem;
use App\Models\Material;
use App\Models\Stock;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MaterialRequestController extends Controller
{
    // Menampilkan Halaman Request
    public function index()
    {
        // Ambil semua request beserta detail barang dan usernya
        $requests = MaterialRequest::with(['user', 'items.material'])->latest()->get();
        $materials = Material::all(); // Untuk dropdown form minta barang

        return view('requests.index', compact('request', 'materials'));
    }

    // ROLE: PEMINTA -> Mengajukan Barang
    public function store(Request $request)
    {
        $request->validate([
            'material_id' => 'required',
            'qty' => 'required|integer|min:1',
            'notes' => 'required|string'
        ]);

        DB::transaction(function () use ($request) {
            // 1. Buat Header Permintaan
            $newReq = MaterialRequest::create([
                'user_id' => auth()->id(),
                'notes' => $request->notes,
                'status' => 'pending'
            ]);

            // 2. Masukkan Detail Barang
            RequestItem::create([
                'request_id' => $newReq->id,
                'material_id' => $request->material_id,
                'qty_requested' => $request->qty
            ]);
        });

        return back()->with('success', 'Permintaan berhasil diajukan ke Supervisor!');
    }

    // ROLE: SUPERVISOR -> Approve Permintaan
    public function approve($id)
    {
        $req = MaterialRequest::findOrFail($id);
        $req->update(['status' => 'approved']);
        return back()->with('success', 'Permintaan di-Approve. Diteruskan ke Operator!');
    }

    // ROLE: SUPERVISOR -> Reject Permintaan
    public function reject($id)
    {
        $req = MaterialRequest::findOrFail($id);
        $req->update(['status' => 'rejected']);
        return back()->with('success', 'Permintaan di-Tolak!');
    }

    // ROLE: OPERATOR -> Eksekusi Barang (Potong Stok Otomatis Terintegrasi)
    public function process($id)
    {
        try {
            DB::transaction(function () use ($id) {
                $req = MaterialRequest::with('items')->findOrFail($id);
                
                foreach ($req->items as $item) {
                    // Cari stok yang cukup di rak manapun
                    $stock = Stock::where('material_id', $item->material_id)
                                  ->where('qty', '>=', $item->qty_requested)
                                  ->first();

                    if (!$stock) {
                        throw new \Exception("Stok tidak mencukupi untuk diproses!");
                    }

                    // 1. Potong Stok
                    $stock->decrement('qty', $item->qty_requested);

                    // 2. Catat Histori Transaksi (Log)
                    Transaction::create([
                        'material_id' => $item->material_id,
                        'location_id' => $stock->location_id,
                        'user_id' => auth()->id(), // Operator yang proses
                        'type' => 'OUT',
                        'qty' => $item->qty_requested,
                        'transaction_date' => now()
                    ]);
                }

                // 3. Ubah status request jadi Selesai
                $req->update(['status' => 'processed']);
            });

            return back()->with('success', 'Barang berhasil diproses. Stok Otomatis Berkurang!');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}