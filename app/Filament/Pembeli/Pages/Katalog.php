<?php

namespace App\Filament\Pembeli\Pages;

use App\Models\Keranjang;
use App\Models\KategoriProduk;
use App\Models\Produk;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Auth;

class Katalog extends Page
{
    protected string $view = 'filament.pembeli.pages.katalog';

    public static function getNavigationIcon(): string|\BackedEnum|null { return 'heroicon-o-shopping-bag'; }
    public static function getNavigationLabel(): string { return 'Katalog Produk'; }
    public static function getNavigationSort(): ?int { return 1; }

    public ?string $search = '';
    public ?string $kategoriFilter = '';

    public function getViewData(): array
    {
        $query = Produk::with('kategoriProduk', 'supplier')->where('stok', '>', 0);

        if ($this->search) {
            $query->where('nama_produk', 'like', '%' . $this->search . '%');
        }
        if ($this->kategoriFilter) {
            $query->where('id_kategori', $this->kategoriFilter);
        }

        return [
            'produks' => $query->get(),
            'kategoris' => KategoriProduk::all(),
            'cartCount' => Keranjang::where('id_user', Auth::id())->sum('jumlah'),
        ];
    }

    public function tambahKeranjang(int $produkId): void
    {
        $existing = Keranjang::where('id_user', Auth::id())
            ->where('id_produk', $produkId)
            ->first();

        if ($existing) {
            $existing->increment('jumlah');
        } else {
            Keranjang::create([
                'id_user' => Auth::id(),
                'id_produk' => $produkId,
                'jumlah' => 1,
            ]);
        }

        Notification::make()->title('Ditambahkan ke keranjang!')->success()->send();
    }
}
