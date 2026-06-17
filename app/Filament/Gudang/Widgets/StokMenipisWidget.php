<?php

namespace App\Filament\Gudang\Widgets;

use App\Models\Produk;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class StokMenipisWidget extends BaseWidget
{
    protected static ?string $heading = '⚠️ Stok Menipis - Perlu Restock';
    protected static ?int $sort = 2;

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Produk::query()
                    ->whereColumn('stok', '<=', 'stok_minimum')
                    ->with(['supplier', 'kategoriProduk'])
                    ->orderBy('stok')
            )
            ->columns([
                TextColumn::make('nama_produk')->label('Produk')->searchable(),
                TextColumn::make('kategoriProduk.nama_kategori')->label('Kategori')->badge(),
                TextColumn::make('stok')->label('Stok Saat Ini')->badge()->color('danger'),
                TextColumn::make('stok_minimum')->label('Minimum'),
                TextColumn::make('supplier.nama_supplier')->label('Supplier'),
            ])
            ->paginated(false);
    }
}
