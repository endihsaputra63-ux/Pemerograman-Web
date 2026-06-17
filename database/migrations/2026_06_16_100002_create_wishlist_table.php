<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wishlist', function (Blueprint $table) {
            $table->id('id_wishlist');
            $table->foreignId('id_user')->constrained('user', 'id_user')->cascadeOnDelete();
            $table->foreignId('id_produk')->constrained('produk', 'id_produk')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['id_user', 'id_produk']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wishlist');
    }
};
