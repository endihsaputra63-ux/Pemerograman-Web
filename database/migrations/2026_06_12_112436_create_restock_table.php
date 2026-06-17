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
        Schema::create('restock', function (Blueprint $table) {
            $table->id('id_restock');
            $table->foreignId('id_produk')->constrained('produk', 'id_produk');
            $table->foreignId('id_supplier')->constrained('supplier', 'id_supplier');
            $table->foreignId('id_user')->constrained('user', 'id_user');
            $table->integer('jumlah');
            $table->timestamp('tanggal');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('restock');
    }
};
