@extends('layouts.wms')
@section('title', 'Material Request Flow')

@section('content')

<!-- Alert Notifikasi -->
@if(session('success'))
<div class="bg-green-100 border-l-4 border-pge-green text-pge-green p-4 mb-4 shadow-sm">
    <p class="font-bold">Berhasil</p><p>{{ session('success') }}</p>
</div>
@endif
@if(session('error'))
<div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4 shadow-sm">
    <p class="font-bold">Gagal</p><p>{{ session('error') }}</p>
</div>
@endif

<div class="flex flex-col lg:flex-row gap-6">

    <!-- FORM PENGAJUAN (Hanya terlihat oleh PEMINTA) -->
    @if(auth()->user()->role == 'peminta')
    <div class="w-full lg:w-1/3 bg-white rounded-lg shadow-sm border-t-4 border-pge-light p-6">
        <h3 class="text-lg font-bold text-gray-800 mb-4"><i class="fas fa-plus-circle text-pge-light mr-2"></i> Form Permintaan</h3>
        <form action="{{ route('requests.store') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Pilih Material</label>
                <select name="material_id" required class="w-full border-gray-300 rounded focus:ring-pge-light focus:border-pge-light">
                    <option value="">-- Pilih Material --</option>
                    @foreach($materials as $mat)
                        <option value="{{ $mat->id }}">{{ $mat->kimap }} - {{ $mat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Jumlah (Qty)</label>
                <input type="number" name="qty" min="1" required class="w-full border-gray-300 rounded focus:ring-pge-light focus:border-pge-light">
            </div>
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-1">Keterangan / Tujuan</label>
                <textarea name="notes" rows="3" required class="w-full border-gray-300 rounded focus:ring-pge-light focus:border-pge-light"></textarea>
            </div>
            <button type="submit" class="w-full bg-pge-green hover:bg-green-700 text-white font-bold py-2 px-4 rounded shadow transition">
                Ajukan Permintaan
            </button>
        </form>
    </div>
    @endif

    <!-- TABEL DATA REQUEST (Dilihat Semua Role, Tapi Tombol Beda) -->
    <div class="w-full {{ auth()->user()->role == 'peminta' ? 'lg:w-2/3' : 'lg:w-full' }} bg-white rounded-lg shadow-sm overflow-hidden">
        <div class="bg-gray-100 p-4 border-b">
            <h3 class="text-lg font-bold text-gray-800"><i class="fas fa-tasks text-blue-500 mr-2"></i> Status Permintaan Sistem</h3>
        </div>
        <table class="min-w-full leading-normal">
            <thead>
                <tr class="bg-gray-50 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">
                    <th class="px-5 py-3 border-b">ID & Tgl</th>
                    <th class="px-5 py-3 border-b">Peminta</th>
                    <th class="px-5 py-3 border-b">Material & Qty</th>
                    <th class="px-5 py-3 border-b text-center">Status</th>
                    <th class="px-5 py-3 border-b text-center">Aksi Role</th>
                </tr>
            </thead>
            <tbody class="text-sm">
                @forelse($requests as $req)
                <tr class="hover:bg-gray-50 border-b">
                    <td class="px-5 py-4">
                        <span class="font-bold text-gray-800">REQ-#{{ str_pad($req->id, 4, '0', STR_PAD_LEFT) }}</span><br>
                        <span class="text-xs text-gray-500">{{ $req->created_at->format('d M Y') }}</span>
                    </td>
                    <td class="px-5 py-4 font-semibold text-pge-green">{{ $req->user->name }}</td>
                    <td class="px-5 py-4">
                        @foreach($req->items as $item)
                            <div class="mb-1">
                                <span class="font-bold">{{ $item->material->kimap }}</span><br>
                                <span class="text-xs text-gray-500">{{ $item->material->name }} (<b>{{ $item->qty_requested }} {{ $item->material->unit }}</b>)</span>
                            </div>
                        @endforeach
                        <p class="text-xs text-gray-400 mt-2">Ket: {{ $req->notes }}</p>
                    </td>
                    <td class="px-5 py-4 text-center">
                        @if($req->status == 'pending')
                            <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs font-bold">Menunggu Spv</span>
                        @elseif($req->status == 'approved')
                            <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-xs font-bold">Disetujui Spv</span>
                        @elseif($req->status == 'rejected')
                            <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-bold">Ditolak</span>
                        @else
                            <span class="bg-green-100 text-pge-green px-3 py-1 rounded-full text-xs font-bold">Selesai / Diambil</span>
                        @endif
                    </td>
                    <td class="px-5 py-4 text-center">
                        <!-- AKSI SUPERVISOR -->
                        @if(auth()->user()->role == 'supervisor' && $req->status == 'pending')
                            <div class="flex justify-center space-x-2">
                                <form action="{{ route('requests.approve', $req->id) }}" method="POST">
                                    @csrf <button class="bg-blue-500 hover:bg-blue-600 text-white p-2 rounded shadow text-xs"><i class="fas fa-check"></i> Approve</button>
                                </form>
                                <form action="{{ route('requests.reject', $req->id) }}" method="POST">
                                    @csrf <button class="bg-red-500 hover:bg-red-600 text-white p-2 rounded shadow text-xs"><i class="fas fa-times"></i> Reject</button>
                                </form>
                            </div>
                        @endif

                        <!-- AKSI OPERATOR -->
                        @if(auth()->user()->role == 'operator' && $req->status == 'approved')
                            <form action="{{ route('requests.process', $req->id) }}" method="POST">
                                @csrf
                                <button class="bg-pge-green hover:bg-green-700 text-white px-3 py-2 rounded shadow text-xs font-bold w-full">
                                    <i class="fas fa-box-open mr-1"></i> Proses Barang
                                </button>
                            </form>
                        @endif

                        <!-- JIKA SELESAI -->
                        @if($req->status == 'processed')
                            <span class="text-xs text-gray-400"><i class="fas fa-lock"></i> Locked</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center py-4 text-gray-500">Belum ada request material.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection