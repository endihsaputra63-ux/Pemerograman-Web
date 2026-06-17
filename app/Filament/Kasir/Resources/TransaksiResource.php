<?php

namespace App\Filament\Kasir\Resources;

use App\Models\Transaksi;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class TransaksiResource extends Resource
{
    protected static ?string $model = Transaksi::class;

    public static function getNavigationIcon(): string|\BackedEnum|null { return 'heroicon-o-banknotes'; }
    public static function getNavigationLabel(): string { return 'Riwayat Transaksi'; }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('id_user')->label('Pembeli')->relationship('user', 'nama')->searchable()->preload()->required(),
            DateTimePicker::make('tanggal')->required()->default(now()),
            TextInput::make('total_harga')->label('Total')->required()->numeric()->prefix('Rp'),
            Select::make('status')->options(['pending'=>'Pending','lunas'=>'Lunas','batal'=>'Batal'])->required()->default('lunas'),
            Select::make('metode_bayar')->label('Metode Bayar')->options(['tunai'=>'Tunai','transfer'=>'Transfer','qris'=>'QRIS'])->required(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id_transaksi')->label('#'),
                TextColumn::make('user.nama')->label('Pembeli')->searchable(),
                TextColumn::make('total_harga')->label('Total')->money('IDR')->sortable(),
                TextColumn::make('status')->badge()->color(fn(string $state)=>match($state){'lunas'=>'success','pending'=>'warning','batal'=>'danger',default=>'gray'}),
                TextColumn::make('metode_bayar')->label('Metode')->badge(),
                TextColumn::make('tanggal')->dateTime('d/m/Y H:i')->sortable(),
            ])
            ->defaultSort('tanggal', 'desc')
            ->filters([SelectFilter::make('status')->options(['pending'=>'Pending','lunas'=>'Lunas','batal'=>'Batal'])])
            ->recordActions([EditAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => \App\Filament\Kasir\Resources\TransaksiResource\Pages\ListTransaksis::route('/'),
            'create' => \App\Filament\Kasir\Resources\TransaksiResource\Pages\CreateTransaksi::route('/create'),
            'edit' => \App\Filament\Kasir\Resources\TransaksiResource\Pages\EditTransaksi::route('/{record}/edit'),
        ];
    }
}
