<x-filament-panels::page>
    <div>
        <div style="display: flex; gap: 12px; margin-bottom: 24px; flex-wrap: wrap;">
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari produk..." style="flex: 1; min-width: 200px; padding: 10px 16px; border: 1px solid #e5e7eb; border-radius: 12px; font-size: 14px; outline: none;">
            <select wire:model.live="kategoriFilter" style="padding: 10px 16px; border: 1px solid #e5e7eb; border-radius: 12px; font-size: 14px; outline: none; min-width: 160px;">
                <option value="">Semua Kategori</option>
                @foreach($kategoris as $kat)
                    <option value="{{ $kat->id_kategori }}">{{ $kat->nama_kategori }}</option>
                @endforeach
            </select>
        </div>

        <div style="background: #fff7ed; border: 1px solid #fed7aa; border-radius: 12px; padding: 12px 20px; margin-bottom: 24px; display: flex; align-items: center; justify-content: space-between;">
            <span style="font-size: 14px; font-weight: 600; color: #9a3412;">🛒 Keranjang: {{ $cartCount }} item</span>
            <a href="{{ route('filament.pembeli.pages.keranjang') }}" style="font-size: 13px; font-weight: 700; color: #ea580c; text-decoration: none;">Lihat Keranjang →</a>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 20px;">
            @forelse($produks as $produk)
                <div style="background: white; border: 1px solid #e5e7eb; border-radius: 16px; padding: 20px; display: flex; flex-direction: column; justify-content: space-between; transition: box-shadow 0.2s; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
                    <div>
                        <div style="background: #f3f4f6; border-radius: 12px; height: 120px; display: flex; align-items: center; justify-content: center; margin-bottom: 12px; overflow: hidden;">
                            @if($produk->gambar)
                                <img src="{{ asset('storage/' . $produk->gambar) }}" style="width: 100%; height: 100%; object-fit: cover;">
                            @else
                                <span style="font-size: 48px;">🏗️</span>
                            @endif
                        </div>
                        <span style="font-size: 10px; font-weight: 700; color: #ea580c; text-transform: uppercase; letter-spacing: 0.5px;">{{ $produk->kategoriProduk?->nama_kategori }}</span>
                        <h4 style="font-weight: 700; font-size: 14px; color: #111827; margin-top: 4px;">{{ $produk->nama_produk }}</h4>
                        <p style="font-size: 12px; color: #6b7280; margin-top: 4px;">Stok: {{ $produk->stok }} {{ $produk->satuan }}</p>
                    </div>
                    <div style="margin-top: 16px; padding-top: 12px; border-top: 1px solid #f3f4f6; display: flex; align-items: center; justify-content: space-between;">
                        <div>
                            <span style="font-weight: 700; font-size: 15px; color: #ea580c;">Rp {{ number_format($produk->harga_jual, 0, ',', '.') }}</span>
                            <span style="font-size: 11px; color: #9ca3af;">/{{ $produk->satuan }}</span>
                        </div>
                        <button wire:click="tambahKeranjang({{ $produk->id_produk }})" style="background: #f97316; color: white; border: none; font-size: 12px; font-weight: 700; padding: 8px 14px; border-radius: 10px; cursor: pointer;">
                            + Keranjang
                        </button>
                    </div>
                </div>
            @empty
                <div style="grid-column: 1 / -1; text-align: center; padding: 60px 0; color: #9ca3af;">
                    <p style="font-size: 16px;">Tidak ada produk ditemukan.</p>
                </div>
            @endforelse
        </div>
    </div>
</x-filament-panels::page>
