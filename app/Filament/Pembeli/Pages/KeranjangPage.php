<?php

namespace App\Filament\Pembeli\Pages;

use App\Models\DetailTransaksi;
use App\Models\Keranjang;
use App\Models\Produk;
use App\Models\Transaksi;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class KeranjangPage extends Page
{
    protected string $view = 'filament.pembeli.pages.keranjang';
    protected static ?string $slug = 'keranjang';

    public static function getNavigationIcon(): string|\BackedEnum|null { return 'heroicon-o-shopping-cart'; }
    public static function getNavigationLabel(): string { return 'Keranjang'; }
    public static function getNavigationSort(): ?int { return 2; }

    public string $metode_bayar = 'transfer';

    public function getViewData(): array
    {
        $items = Keranjang::with('produk.kategoriProduk')
            ->where('id_user', Auth::id())
            ->get();

        $total = $items->sum(fn($item) => $item->jumlah * $item->produk->harga_jual);

        return [
            'items' => $items,
            'total' => $total,
        ];
    }

    public function tambahJumlah(int $id): void
    {
        $item = Keranjang::where('id_user', Auth::id())->where('id_keranjang', $id)->first();
        if ($item && $item->jumlah < $item->produk->stok) {
            $item->increment('jumlah');
        }
    }

    public function kurangiJumlah(int $id): void
    {
        $item = Keranjang::where('id_user', Auth::id())->where('id_keranjang', $id)->first();
        if ($item) {
            if ($item->jumlah <= 1) {
                $item->delete();
            } else {
                $item->decrement('jumlah');
            }
        }
    }

    public function hapusItem(int $id): void
    {
        Keranjang::where('id_user', Auth::id())->where('id_keranjang', $id)->delete();
        Notification::make()->title('Item dihapus dari keranjang')->warning()->send();
    }

    public function checkout(): void
    {
        $items = Keranjang::with('produk')
            ->where('id_user', Auth::id())
            ->get();

        if ($items->isEmpty()) {
            Notification::make()->title('Keranjang kosong!')->danger()->send();
            return;
        }

        // Cek stok cukup
        foreach ($items as $item) {
            if ($item->jumlah > $item->produk->stok) {
                Notification::make()
                    ->title("Stok {$item->produk->nama_produk} tidak cukup (sisa: {$item->produk->stok})")
                    ->danger()->send();
                return;
            }
        }

        DB::transaction(function () use ($items) {
            $total = $items->sum(fn($item) => $item->jumlah * $item->produk->harga_jual);

            // Buat transaksi
            $transaksi = Transaksi::create([
                'id_user' => Auth::id(),
                'id_kasir' => null,
                'tanggal' => now(),
                'total_harga' => $total,
                'status' => 'pending',
                'metode_bayar' => $this->metode_bayar,
            ]);

            // Buat detail transaksi & kurangi stok
            foreach ($items as $item) {
                DetailTransaksi::create([
                    'id_transaksi' => $transaksi->id_transaksi,
                    'id_produk' => $item->id_produk,
                    'jumlah' => $item->jumlah,
                    'harga_satuan' => $item->produk->harga_jual,
                    'subtotal' => $item->jumlah * $item->produk->harga_jual,
                ]);

                // Kurangi stok
                Produk::where('id_produk', $item->id_produk)
                    ->decrement('stok', $item->jumlah);
            }

            // Kosongkan keranjang
            Keranjang::where('id_user', Auth::id())->delete();
        });

        Notification::make()
            ->title('Checkout berhasil! Pesanan sedang diproses.')
            ->success()->send();

        $this->redirect(route('filament.pembeli.resources.pesanans.index'));
    }
}
