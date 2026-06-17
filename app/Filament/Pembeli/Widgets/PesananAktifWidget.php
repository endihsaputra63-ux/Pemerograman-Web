<?php

namespace App\Filament\Pembeli\Widgets;

use App\Models\Transaksi;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Support\Facades\Auth;

class PesananAktifWidget extends BaseWidget
{
    protected static ?string $heading = 'Pesanan Saya';
    protected static ?int $sort = 1;

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Transaksi::query()
                    ->where('id_user', Auth::id())
                    ->orderByDesc('tanggal')
                    ->limit(5)
            )
            ->columns([
                TextColumn::make('id_transaksi')->label('#ID'),
                TextColumn::make('tanggal')->dateTime('d M Y H:i'),
                TextColumn::make('total_harga')->label('Total')->money('IDR'),
                TextColumn::make('status')->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'lunas' => 'success',
                        'pending' => 'warning',
                        'diproses' => 'info',
                        'batal' => 'danger',
                        default => 'gray',
                    }),
                TextColumn::make('metode_bayar')->label('Metode'),
            ])
            ->paginated(false);
    }
}
