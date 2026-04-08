@extends('layouts.wms')
@section('title', 'Stok Opname')

@section('content')

@if(session('success'))
<div class="bg-green-100 border-l-4 border-pge-green text-pge-green p-4 mb-4 shadow-sm">
    <p class="font-bold">Berhasil</p><p>{{ session('success') }}</p>
</div>
@endif

<div class="mb-6">
    <form action="{{ route('opname.store') }}" method="POST">
        @csrf
        <button type="submit" class="bg-pge-green hover:bg-green-700 text-white font-bold py-2 px-4 rounded shadow-md transition">
            <i class="fas fa-plus-circle mr-2"></i> Buat Draft Stok Opname Baru
        </button>
    </form>
</div>

@foreach($opnames as $opname)
<div class="bg-white rounded-lg shadow-md mb-8 overflow-hidden border-t-4 {{ $opname->status == 'completed' ? 'border-blue-500' : 'border-yellow-500' }}">
    <div class="bg-gray-50 p-4 flex justify-between items-center border-b">
        <div>
            <h3 class="font-bold text-gray-800 text-lg">Periode: {{ \Carbon\Carbon::parse($opname->period_start)->format('d M Y - H:i') }}</h3>
            <p class="text-sm text-gray-500">ID: OP-{{ str_pad($opname->id, 4, '0', STR_PAD_LEFT) }}</p>
        </div>
        <div>
            @if($opname->status == 'completed')
                <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-sm font-bold"><i class="fas fa-check-circle"></i> Selesai</span>
                <a href="{{ route('opname.pdf', $opname->id) }}" target="_blank" class="ml-2 bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded shadow text-sm font-bold transition">
                    Cetak PDF
                </a>
            @else
                <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-sm font-bold"><i class="fas fa-clock"></i> Menunggu Fisik</span>
            @endif
        </div>
    </div>

    <form action="{{ route('opname.submit', $opname->id) }}" method="POST">
        @csrf
        <table class="min-w-full leading-normal">
            <thead>
                <tr class="bg-gray-100 text-left text-xs font-bold text-gray-600 uppercase">
                    <th class="px-5 py-3 border-b">KIMAP</th>
                    <th class="px-5 py-3 border-b">Lokasi</th>
                    <th class="px-5 py-3 border-b text-center">Stok Sistem</th>
                    <th class="px-5 py-3 border-b text-center">Hitung Fisik</th>
                </tr>
            </thead>
            <tbody class="text-sm">
                @foreach($opname->details as $item)
                <tr class="border-b">
                    <td class="px-5 py-3 font-bold text-pge-green">{{ $item->material->kimap ?? '-' }}</td>
                    <td class="px-5 py-3 font-semibold">{{ $item->location->code ?? '-' }}</td>
                    <td class="px-5 py-3 text-center text-lg font-bold">{{ $item->system_qty }}</td>
                    <td class="px-5 py-3 text-center">
                        @if($opname->status == 'draft')
                            <input type="number" name="fisik[{{ $item->id }}]" required min="0" value="{{ $item->system_qty }}" class="w-20 text-center border-gray-300 rounded">
                        @else
                            <span class="text-lg font-bold">{{ $item->physical_qty }}</span>
                            <br><span class="text-xs {{ $item->status == 'match' ? 'text-green-500' : 'text-red-500' }}">{{ strtoupper($item->status) }}</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        
        @if($opname->status == 'draft')
        <div class="p-4 bg-gray-50 text-right">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded shadow transition">
                Submit Opname
            </button>
        </div>
        @endif
    </form>
</div>
@endforeach
@endsection