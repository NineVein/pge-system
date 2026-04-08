@extends('layouts.wms')

@section('title', 'Dashboard WMS')

@section('content')
<div class="mb-6">
    <h3 class="text-gray-700 text-lg font-bold">Selamat Datang, {{ auth()->user()->name }}</h3>
    <p class="text-sm text-gray-500">Pertamina Geothermal Energy - Warehouse Management System</p>
</div>

<!-- Card Metrics -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    
    <!-- Card Total Stok -->
    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-pge-green">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-green-100 text-pge-green mr-4">
                <i class="fas fa-boxes fa-2x"></i>
            </div>
            <div>
                <p class="mb-2 text-sm font-medium text-gray-600">Total Fisik Stok</p>
                <p class="text-2xl font-semibold text-gray-800">{{ $totalStock }} Item</p>
            </div>
        </div>
    </div>

    <!-- Card Jenis Material -->
    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-500">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-blue-100 text-blue-500 mr-4">
                <i class="fas fa-cubes fa-2x"></i>
            </div>
            <div>
                <p class="mb-2 text-sm font-medium text-gray-600">Jenis Material</p>
                <p class="text-2xl font-semibold text-gray-800">{{ $totalMaterialTypes }} SKU</p>
            </div>
        </div>
    </div>

    <!-- Card Stok Minimum (Alert) -->
    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-red-500">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-red-100 text-red-500 mr-4">
                <i class="fas fa-exclamation-triangle fa-2x"></i>
            </div>
            <div>
                <p class="mb-2 text-sm font-medium text-gray-600">Stok Menipis</p>
                <p class="text-2xl font-semibold text-red-600">{{ $lowStockMaterials }} Material</p>
            </div>
        </div>
    </div>

    <!-- Card Lokasi Gudang -->
    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-pge-light">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-lime-100 text-pge-light mr-4">
                <i class="fas fa-map-marker-alt fa-2x"></i>
            </div>
            <div>
                <p class="mb-2 text-sm font-medium text-gray-600">Lokasi / Rak</p>
                <p class="text-2xl font-semibold text-gray-800">{{ $totalLocations }} Area</p>
            </div>
        </div>
    </div>

</div>

<!-- Quick Actions & Info -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white p-6 rounded-lg shadow-md border-t-2 border-pge-green">
        <h4 class="font-bold text-gray-700 mb-4"><i class="fas fa-info-circle text-pge-light mr-2"></i> Status Sistem</h4>
        <p class="text-gray-600 text-sm mb-2">Sistem terintegrasi secara Single Flow.</p>
        <ul class="list-disc list-inside text-sm text-gray-500 space-y-1">
            <li>Peminta: Mengajukan Material</li>
            <li>Supervisor: Memvalidasi (Approve/Reject)</li>
            <li>Operator: Memproses Barang & Update Stok</li>
        </ul>
    </div>
</div>
@endsection