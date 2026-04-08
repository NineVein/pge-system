@extends('layouts.wms')
@section('title', 'Data Inventory Material')

@section('content')
<!-- Library Scanner HTML5 -->
<script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>

<!-- Alert Success/Error -->
@if(session('success'))
<div class="bg-green-100 border-l-4 border-pge-green text-pge-green p-4 mb-4 shadow-sm fixed top-4 right-4 z-40 max-w-sm rounded-lg" role="alert">
    <p class="font-bold">Berhasil</p>
    <p>{{ session('success') }}</p>
</div>
@endif
@if(session('error'))
    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4 shadow-sm fixed top-4 right-4 z-40 max-w-sm rounded-lg" role="alert">
        <p class="font-bold">Gagal</p>
        <p>{{ session('error') }}</p>
    </div>
@endif

<!-- Header Area -->
<div class="bg-white p-6 rounded-lg shadow-sm mb-6 flex flex-col md:flex-row justify-between items-center border-t-4 border-pge-light">
    <!-- Form Pencarian -->
    <form method="GET" action="{{ route('inventory.index') }}" class="w-full md:w-1/3 mb-4 md:mb-0">
        <div class="relative">
            <input type="text" name="search" value="{{ $search }}" placeholder="Cari Kode KIMAP atau Nama Barang..." class="w-full pl-10 pr-4 py-2 border rounded-lg focus:ring-pge-light focus:border-pge-light border-gray-300">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                <i class="fas fa-search"></i>
            </div>
        </div>
    </form>

    <!-- Tombol Fitur -->
    <div class="flex space-x-2">
        <button onclick="document.getElementById('excelModal').classList.remove('hidden')" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-semibold shadow transition text-sm">
            <i class="fas fa-file-excel mr-1"></i> Import Excel
        </button>
        <button onclick="startScanner()" class="bg-gray-800 hover:bg-gray-900 text-white px-4 py-2 rounded-lg font-semibold shadow transition text-sm">
            <i class="fas fa-barcode mr-1"></i> Scan Kamera
        </button>
    </div>
</div>

<!-- Table Data Stok -->
<div class="bg-white rounded-lg shadow-sm overflow-hidden">
    <table class="min-w-full leading-normal">
        <thead>
            <tr class="bg-gray-100 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">
                <th class="px-5 py-3 border-b border-gray-200">KIMAP</th>
                <th class="px-5 py-3 border-b border-gray-200">Nama Material</th>
                <th class="px-5 py-3 border-b border-gray-200 text-center">Qty / Satuan</th>
                <th class="px-5 py-3 border-b border-gray-200">Lokasi</th>
                <th class="px-5 py-3 border-b border-gray-200 text-center">Status</th>
                <th class="px-5 py-3 border-b border-gray-200 text-center">Action (Visual)</th>
            </tr>
        </thead>
        <tbody class="text-sm">
            @forelse($stocks as $stock)
            <tr class="hover:bg-gray-50 transition border-b border-gray-200">
                <td class="px-5 py-4 font-bold text-pge-green">{{ $stock->material->kimap }}</td>
                <td class="px-5 py-4 font-medium">{{ $stock->material->name }}</td>
                <td class="px-5 py-4 text-center">
                    <span class="font-bold text-lg {{ $stock->qty <= $stock->material->min_stock ? 'text-red-500' : 'text-gray-800' }}">
                        {{ $stock->qty }}
                    </span> 
                    <span class="text-xs text-gray-500">{{ $stock->material->unit }}</span>
                </td>
                <td class="px-5 py-4 text-gray-700">
                    <span class="bg-blue-100 text-blue-800 text-xs font-bold px-2 py-1 rounded">
                        <i class="fas fa-map-marker-alt text-blue-500"></i> {{ $stock->location->code }}
                    </span>
                    <br><span class="text-xs text-gray-400">{{ $stock->location->name }}</span>
                </td>
                <td class="px-5 py-4 text-center">
                    @if($stock->qty <= $stock->material->min_stock)
                        <span class="bg-red-100 text-red-600 px-2 py-1 rounded-full text-xs font-bold">Kritis</span>
                    @else
                        <span class="bg-green-100 text-pge-green px-2 py-1 rounded-full text-xs font-bold">Aman</span>
                    @endif
                </td>
                <td class="px-5 py-4 text-center">
                    <!-- TOMBOL MATA UNTUK MEMUNCULKAN DENAH LOKASI RAK -->
                    <button onclick="showMapModal('{{ strtolower($stock->location->svg_coordinates) }}')" title="Lihat di Denah" class="bg-gray-100 text-gray-600 hover:text-white hover:bg-pge-light rounded-full p-2 transition shadow">
                        <i class="fas fa-eye fa-lg"></i>
                    </button>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-5 py-4 text-center text-red-500 font-bold bg-red-50">Data Material Tidak Ditemukan!</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <!-- Paginasi (kalau data > 10 otomatis ke page 2) -->
    <div class="px-5 py-3">
        {{ $stocks->links() }}
    </div>
</div>

<!-- ============================================== -->
<!-- MODAL MAP GAMBAR CUSTOM (FIXED PATH VER.) -->
<!-- ============================================== -->
<div id="mapModal" class="fixed inset-0 bg-black/75 z-50 hidden justify-center items-center backdrop-blur-md transition-opacity">
    <div class="bg-white w-11/12 md:w-[90%] lg:w-[75%] rounded-lg shadow-2xl p-6 relative max-h-[90vh] overflow-y-auto">
        <button onclick="closeMapModal()" class="absolute top-4 right-4 text-red-500 hover:text-white text-2xl font-bold hover:bg-red-600 bg-red-100 w-10 h-10 rounded-full flex justify-center items-center transition z-50 shadow-md">&times;</button>
        
        <h3 class="text-xl font-bold mb-1 text-gray-800"><i class="fas fa-map-marked-alt text-pge-light mr-2"></i> Radar Peta Lokasi Material</h3>
        <p class="text-sm text-gray-500 mb-4">Gudang Penyimpanan PGE - Pin Berkedip menunjukkan target material yang dicari.</p>
        
        <div class="w-full border-4 border-pge-green rounded-lg relative overflow-hidden bg-gray-100 flex justify-center items-center" style="height: 60vh;">
            
            <!-- IMAGE BASE (Src Kosong, Diisi oleh JS nanti) -->
            <img id="mapImageBase" src="" alt="Map Loading..." class="absolute w-full h-full object-contain pointer-events-none">
            
            <!-- LAYER MARKER/PIN MAP OVERLAY -->
            <div id="mapMarkersLayer" class="absolute inset-0">
                <!-- PIN RAK-AA -->
                <div id="rak-aa" class="pin-marker hidden absolute flex justify-center items-center transform -translate-x-1/2 -translate-y-1/2" style="top: 25%; left: 30%;">
                    <span class="absolute inline-flex h-[60px] w-[60px] rounded-full bg-red-500 opacity-60 animate-ping"></span>
                    <span class="relative inline-flex rounded-full h-8 w-8 bg-red-600 border-[3px] border-white shadow-[0_0_25px_rgba(255,0,0,1)] items-center justify-center text-white text-sm"><i class="fas fa-crosshairs fa-spin"></i></span>
                    <div class="absolute -bottom-8 bg-black/80 text-white font-bold px-3 py-1 text-xs rounded-full border border-gray-500 whitespace-nowrap shadow-lg">TARGET LOKASI RAK-AA</div>
                </div>

                <!-- PIN RAK-AB -->
                <div id="rak-ab" class="pin-marker hidden absolute flex justify-center items-center transform -translate-x-1/2 -translate-y-1/2" style="top: 45%; left: 50%;">
                    <span class="absolute inline-flex h-[60px] w-[60px] rounded-full bg-red-500 opacity-60 animate-ping"></span>
                    <span class="relative inline-flex rounded-full h-8 w-8 bg-red-600 border-[3px] border-white shadow-[0_0_25px_rgba(255,0,0,1)] items-center justify-center text-white text-sm"><i class="fas fa-crosshairs fa-spin"></i></span>
                    <div class="absolute -bottom-8 bg-black/80 text-white font-bold px-3 py-1 text-xs rounded-full border border-gray-500 whitespace-nowrap shadow-lg">TARGET LOKASI RAK-AB</div>
                </div>

                <!-- PIN RAK-CA -->
                <div id="rak-ca" class="pin-marker hidden absolute flex justify-center items-center transform -translate-x-1/2 -translate-y-1/2" style="top: 65%; left: 75%;">
                    <span class="absolute inline-flex h-[60px] w-[60px] rounded-full bg-red-500 opacity-60 animate-ping"></span>
                    <span class="relative inline-flex rounded-full h-8 w-8 bg-red-600 border-[3px] border-white shadow-[0_0_25px_rgba(255,0,0,1)] items-center justify-center text-white text-sm"><i class="fas fa-crosshairs fa-spin"></i></span>
                    <div class="absolute -bottom-8 bg-black/80 text-white font-bold px-3 py-1 text-xs rounded-full border border-gray-500 whitespace-nowrap shadow-lg">TARGET LOKASI RAK-CA</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- SCRIPTS PIN INTERAKTIF -->
<script>
    function showMapModal(kodeRakID) {
        const modal = document.getElementById('mapModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.style.overflow = 'hidden'; // Prevent body scroll

        const imgMap = document.getElementById('mapImageBase');
        
        // FIX PATH: Memaksa Javascript menggunakan root path dari Laravel !
        const baseUrl = "{{ asset('images') }}/";

        // GANTI ZONA MAP (Pastikan ekstensi .jpg atau .png sesuai file aslimu di folder!)
        if (kodeRakID === 'rak-aa' || kodeRakID === 'rak-ab') {
            imgMap.src = baseUrl + "LHD2cas.jpeg";  
        } else if (kodeRakID === 'rak-ca') {
            imgMap.src = baseUrl + "LHD2yard.jpeg";  
        } else {
            imgMap.src = baseUrl + "LHD3warehouse.jpeg";  
        }

        // Reset semua pin agar bersih
        document.querySelectorAll('.pin-marker').forEach(function(el) {
            el.classList.add('hidden');
        });

        // Munculkan hanya pin yang sesuai letak rak
        let targetPin = document.getElementById(kodeRakID);
        if(targetPin) {
            targetPin.classList.remove('hidden');
        } else {
            console.warn("Pin untuk " + kodeRakID + " belum di set HTML-nya");
        }
    }

    function closeMapModal() {
        const modal = document.getElementById('mapModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.style.overflow = 'auto'; // Restore body scroll
        
        // Kosongkan gambar saat ditutup biar animasinya smooth pas buka lagi
        document.getElementById('mapImageBase').src = "";
    }

    // Close modal on outside click
    document.getElementById('mapModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeMapModal();
        }
    });
</script>

<!-- ============================================== -->
<!-- MODAL UPLOAD EXCEL -->
<!-- ============================================== -->
<div id="excelModal" class="fixed inset-0 bg-black/60 z-50 hidden justify-center items-center">
    <div class="bg-white w-full md:w-1/3 rounded-lg shadow-xl p-6 relative">
        <button onclick="document.getElementById('excelModal').classList.add('hidden')" class="absolute top-4 right-4 text-gray-500 hover:text-red-500 text-xl font-bold">&times;</button>
        <h3 class="text-xl font-bold mb-4 text-gray-800"><i class="fas fa-upload text-blue-500 mr-2"></i> Import Data Excel</h3>
        
        <form action="{{ route('inventory.import') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Pilih File (.xlsx, .csv)</label>
                <input type="file" name="file_excel" required class="w-full border border-gray-300 p-2 rounded focus:ring-pge-light">
                <p class="text-xs text-gray-500 mt-2">Format kolom header wajib: <b>kimap, nama_material, satuan, stok_minimum, kode_lokasi, qty</b></p>
            </div>
            <button type="submit" class="w-full bg-pge-green hover:bg-green-700 text-white font-bold py-2 px-4 rounded transition">Upload Sekarang</button>
        </form>
    </div>
</div>

<!-- ============================================== -->
<!-- MODAL BARCODE SCANNER (KAMERA) -->
<!-- ============================================== -->
<div id="scannerModal" class="fixed inset-0 bg-black/80 z-50 hidden justify-center items-center backdrop-blur-sm">
    <div class="bg-white w-full md:w-1/2 rounded-lg shadow-xl p-6 relative">
        <button onclick="stopScanner()" class="absolute top-4 right-4 text-gray-500 hover:text-red-500 text-3xl font-bold z-10">&times;</button>
        <h3 class="text-xl font-bold mb-2 text-center text-gray-800"><i class="fas fa-camera text-pge-light mr-2"></i> Arahkan Barcode ke Kamera</h3>
        <p class="text-xs text-center text-gray-500 mb-4">Sistem akan otomatis mencari kode KIMAP material di database.</p>
        
        <!-- Kotak Kamera Render -->
        <div id="reader" class="w-full rounded overflow-hidden border-4 border-gray-300 shadow-inner"></div>
    </div>
</div>

<script>
    let html5QrcodeScanner;

    function startScanner() {
        document.getElementById('scannerModal').classList.remove('hidden');
        document.getElementById('scannerModal').classList.add('flex');
        
        // Setup Kamera Scanner
        html5QrcodeScanner = new Html5QrcodeScanner("reader", { fps: 10, qrbox: {width: 250, height: 250} }, false);
        
        html5QrcodeScanner.render(function(decodedText, decodedResult) {
            // JIKA BARCODE BERHASIL TERBACA!
            html5QrcodeScanner.clear(); // Matikan kamera
            document.getElementById('scannerModal').classList.add('hidden'); // Tutup modal
            
            // Auto cari di sistem berdasar barcode yg discan
            window.location.href = "{{ route('inventory.index') }}?search=" + decodedText;
            
        }, function(errorMessage) {
            // Proses cari...
        });
    }

    function stopScanner() {
        if(html5QrcodeScanner) { html5QrcodeScanner.clear(); }
        document.getElementById('scannerModal').classList.add('hidden');
        document.getElementById('scannerModal').classList.remove('flex');
    }
</script>

<!-- Library Scanner HTML5 -->
<script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
@endsection