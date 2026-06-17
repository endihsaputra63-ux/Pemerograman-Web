<?php

namespace App\Filament\Admin\Widgets;

use App\Models\LogAktivitas;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class RecentActivityWidget extends BaseWidget
{
    protected static ?string $heading = 'Aktivitas Terbaru';
    protected static ?int $sort = 5;

    public function table(Table $table): Table
    {
        return $table
            ->query(
                LogAktivitas::query()
                    ->with('user')
                    ->orderByDesc('waktu')
                    ->limit(10)
            )
            ->columns([
                TextColumn::make('user.nama')
                    ->label('User'),
                TextColumn::make('aksi')
                    ->label('Aksi')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'create' => 'success',
                        'update' => 'info',
                        'delete' => 'danger',
                        default => 'gray',
                    }),
                TextColumn::make('keterangan')
                    ->label('Keterangan')
                    ->limit(40),
                TextColumn::make('waktu')
                    ->label('Waktu')
                    ->since(),
            ])
            ->paginated(false);
    }
}
