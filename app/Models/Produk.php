<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $table = 'produk';
    protected $primaryKey = 'id_produk';
    protected $fillable = [
        'nama_produk', 'id_kategori', 'satuan', 'harga_jual', 'stok', 'stok_minimum', 'id_supplier', 'gambar'
    ];

    // Relasi Belongs-To ke KategoriProduk
    public function kategoriProduk()
    {
        return $this->belongsTo(KategoriProduk::class, 'id_kategori', 'id_kategori');
    }

    // Relasi Belongs-To ke Supplier
    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'id_supplier', 'id_supplier');
    }

    // Relasi Many-To-Many ke Transaksi
    public function transaksi()
    {
        return $this->belongsToMany(
            Transaksi::class,
            'detail_transaksi',
            'id_produk',
            'id_transaksi'
        )->withPivot('jumlah', 'harga_satuan', 'subtotal');
    }
}