<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Modifikasi Tabel Users untuk Role
        Schema::table('users', function (Blueprint $table) {
            // Tambahkan role jika belum ada
            if (!Schema::hasColumn('users', 'role')) {
                $table->enum('role', ['peminta', 'supervisor', 'operator'])->default('peminta')->after('email');
            }
        });

        // 2. Locations (Lokasi Rak / Area)
        Schema::create('locations', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique(); // ex: RAK-AA
            $table->string('name');
            $table->string('svg_coordinates')->nullable(); // Untuk mapping visual
            $table->timestamps();
        });

        // 3. Materials (Master Barang)
        Schema::create('materials', function (Blueprint $table) {
            $table->id();
            $table->string('kimap')->unique(); // Kode unik barang
            $table->string('name');
            $table->string('unit'); // pcs, box, kg
            $table->integer('min_stock')->default(0); // Untuk alert dashboard
            $table->timestamps();
        });

        // 4. Stock (Pemisahan lokasi dan barang)
        Schema::create('stocks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('material_id')->constrained()->cascadeOnDelete();
            $table->foreignId('location_id')->constrained()->cascadeOnDelete();
            $table->integer('qty')->default(0);
            $table->timestamps();
        });

        // 5. Requests (Header Permintaan)
        Schema::create('requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete(); // Peminta
            $table->enum('status', ['pending', 'approved', 'rejected', 'processed'])->default('pending');
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // 6. Request Items (Detail Permintaan)
        Schema::create('request_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('request_id')->constrained('requests')->cascadeOnDelete();
            $table->foreignId('material_id')->constrained()->cascadeOnDelete();
            $table->integer('qty_requested');
            $table->timestamps();
        });

        // 7. Transactions (Log Keluar Masuk)
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('material_id')->constrained();
            $table->foreignId('location_id')->constrained();
            $table->foreignId('user_id')->constrained(); // Operator yang proses
            $table->enum('type', ['IN', 'OUT']);
            $table->integer('qty');
            $table->date('transaction_date');
            $table->timestamps();
        });

        // 8. Stock Opname & Reports 
        Schema::create('stock_opnames', function (Blueprint $table) {
            $table->id();
            $table->dateTime('period_start');
            $table->dateTime('period_end')->nullable();
            $table->enum('status', ['draft', 'completed'])->default('draft');
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
        });

        Schema::create('stock_opname_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('stock_opname_id')->constrained()->cascadeOnDelete();
            $table->foreignId('material_id')->constrained();
            $table->foreignId('location_id')->constrained();
            $table->integer('system_qty');
            $table->integer('physical_qty')->nullable();
            $table->integer('difference')->default(0);
            $table->enum('status', ['match', 'mismatch', 'pending'])->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_opname_details');
        Schema::dropIfExists('stock_opnames');
        Schema::dropIfExists('transactions');
        Schema::dropIfExists('request_items');
        Schema::dropIfExists('requests');
        Schema::dropIfExists('stocks');
        Schema::dropIfExists('materials');
        Schema::dropIfExists('locations');
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};