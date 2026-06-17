<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('produk', function (Blueprint $table) {
            $table->id('id_produk');
            $table->string('nama_produk');
            $table->foreignId('id_kategori')->constrained('kategori_produk', 'id_kategori');
            $table->string('satuan');
            $table->decimal('harga_jual', 10, 2);
            $table->integer('stok');
            $table->integer('stok_minimum');
            $table->foreignId('id_supplier')->constrained('supplier', 'id_supplier');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produk');
    }
};
