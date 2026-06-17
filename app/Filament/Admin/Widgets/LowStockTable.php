<?php

namespace App\Filament\Admin\Widgets;

use App\Models\Produk;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class LowStockTable extends BaseWidget
{
    protected static ?string $heading = 'Stok Menipis ⚠️';
    protected static ?int $sort = 4;
    protected int|string|array $columnSpan = 1;

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Produk::query()
                    ->whereColumn('stok', '<=', 'stok_minimum')
                    ->orderBy('stok', 'asc')
                    ->limit(10)
            )
            ->columns([
                TextColumn::make('nama_produk')
                    ->label('Produk')
                    ->searchable(),
                TextColumn::make('stok')
                    ->label('Stok')
                    ->badge()
                    ->color('danger'),
                TextColumn::make('stok_minimum')
                    ->label('Minimum'),
                TextColumn::make('supplier.nama_supplier')
                    ->label('Supplier'),
            ])
            ->paginated(false);
    }
}
