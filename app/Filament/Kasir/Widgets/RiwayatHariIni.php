<?php

namespace App\Filament\Kasir\Widgets;

use App\Models\Transaksi;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Support\Carbon;

class RiwayatHariIni extends BaseWidget
{
    protected static ?string $heading = 'Transaksi Hari Ini';
    protected static ?int $sort = 2;

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Transaksi::query()
                    ->with('user')
                    ->whereDate('tanggal', Carbon::today())
                    ->orderByDesc('tanggal')
                    ->limit(10)
            )
            ->columns([
                TextColumn::make('id_transaksi')->label('#'),
                TextColumn::make('user.nama')->label('Pembeli'),
                TextColumn::make('total_harga')->label('Total')->money('IDR'),
                TextColumn::make('status')->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'lunas' => 'success',
                        'pending' => 'warning',
                        default => 'gray',
                    }),
                TextColumn::make('metode_bayar')->label('Metode')->badge(),
                TextColumn::make('tanggal')->since(),
            ])
            ->paginated(false);
    }
}
