<x-filament-panels::page>
    <div>
        <h2 style="font-size: 20px; font-weight: 800; color: #111827; margin-bottom: 20px;">🛒 Keranjang Belanja</h2>

        @if($items->isEmpty())
            <div style="background: white; border: 1px solid #e5e7eb; border-radius: 16px; padding: 60px 20px; text-align: center;">
                <span style="font-size: 48px; display: block; margin-bottom: 12px;">🛒</span>
                <p style="color: #6b7280; font-size: 14px;">Keranjang kosong. <a href="{{ route('filament.pembeli.pages.katalog') }}" style="color: #ea580c; font-weight: 700; text-decoration: none;">Belanja sekarang →</a></p>
            </div>
        @else
            {{-- Items --}}
            <div style="background: white; border: 1px solid #e5e7eb; border-radius: 16px; overflow: hidden; margin-bottom: 20px;">
                @foreach($items as $item)
                    <div style="display: flex; align-items: center; justify-content: space-between; padding: 16px 20px; border-bottom: 1px solid #f3f4f6;">
                        <div style="display: flex; align-items: center; gap: 16px;">
                            <div style="background: #f3f4f6; border-radius: 10px; width: 56px; height: 56px; display: flex; align-items: center; justify-content: center;">
                                <span style="font-size: 24px;">🏗️</span>
                            </div>
                            <div>
                                <h4 style="font-weight: 700; font-size: 14px; color: #111827; margin: 0;">{{ $item->produk->nama_produk }}</h4>
                                <p style="font-size: 12px; color: #6b7280; margin: 2px 0 0 0;">{{ $item->produk->kategoriProduk?->nama_kategori }} · Rp {{ number_format($item->produk->harga_jual, 0, ',', '.') }}/{{ $item->produk->satuan }}</p>
                            </div>
                        </div>
                        <div style="display: flex; align-items: center; gap: 16px;">
                            <div style="display: flex; align-items: center; gap: 6px; background: #f3f4f6; border-radius: 10px; padding: 4px 8px;">
                                <button wire:click="kurangiJumlah({{ $item->id_keranjang }})" style="width: 28px; height: 28px; border-radius: 6px; background: white; border: 1px solid #e5e7eb; font-weight: 700; cursor: pointer; font-size: 14px;">−</button>
                                <span style="font-weight: 700; font-size: 14px; width: 30px; text-align: center; display: inline-block;">{{ $item->jumlah }}</span>
                                <button wire:click="tambahJumlah({{ $item->id_keranjang }})" style="width: 28px; height: 28px; border-radius: 6px; background: white; border: 1px solid #e5e7eb; font-weight: 700; cursor: pointer; font-size: 14px;">+</button>
                            </div>
                            <span style="font-weight: 700; font-size: 14px; color: #ea580c; min-width: 110px; text-align: right;">Rp {{ number_format($item->jumlah * $item->produk->harga_jual, 0, ',', '.') }}</span>
                            <button wire:click="hapusItem({{ $item->id_keranjang }})" style="color: #ef4444; font-weight: 700; font-size: 18px; background: none; border: none; cursor: pointer;">✕</button>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Checkout --}}
            <div style="background: white; border: 1px solid #e5e7eb; border-radius: 16px; padding: 24px;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                    <span style="font-size: 16px; font-weight: 700; color: #111827;">Total Belanja</span>
                    <span style="font-size: 24px; font-weight: 800; color: #ea580c;">Rp {{ number_format($total, 0, ',', '.') }}</span>
                </div>
                <div style="margin-bottom: 20px;">
                    <label style="display: block; font-size: 11px; font-weight: 700; color: #6b7280; text-transform: uppercase; margin-bottom: 6px;">Metode Pembayaran</label>
                    <select wire:model="metode_bayar" style="width: 100%; padding: 10px 16px; border: 1px solid #e5e7eb; border-radius: 12px; font-size: 14px; outline: none;">
                        <option value="transfer">Transfer Bank</option>
                        <option value="qris">QRIS</option>
                        <option value="tunai">Bayar di Toko (COD)</option>
                    </select>
                </div>
                <button wire:click="checkout" wire:confirm="Yakin mau checkout? Pesanan akan diproses." style="width: 100%; background: #f97316; color: white; border: none; font-size: 14px; font-weight: 800; padding: 16px; border-radius: 12px; cursor: pointer;">
                    Checkout Sekarang →
                </button>
            </div>
        @endif
    </div>
</x-filament-panels::page>
