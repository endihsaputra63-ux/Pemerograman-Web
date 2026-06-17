<?php

namespace App\Filament\Pembeli\Resources;

use App\Models\Transaksi;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class PesananResource extends Resource
{
    protected static ?string $model = Transaksi::class;

    public static function getNavigationIcon(): string|\BackedEnum|null { return 'heroicon-o-clipboard-document-list'; }
    public static function getNavigationLabel(): string { return 'Pesanan Saya'; }
    public static function getModelLabel(): string { return 'Pesanan'; }
    public static function getPluralModelLabel(): string { return 'Pesanan'; }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('id_user', Auth::id());
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id_transaksi')->label('No. Pesanan')->sortable(),
                TextColumn::make('tanggal')->dateTime('d M Y H:i')->sortable(),
                TextColumn::make('total_harga')->label('Total')->money('IDR'),
                TextColumn::make('status')->badge()->color(fn(string $state)=>match($state){'lunas'=>'success','pending'=>'warning','diproses'=>'info','batal'=>'danger',default=>'gray'}),
                TextColumn::make('metode_bayar')->label('Metode'),
            ])
            ->defaultSort('tanggal', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => \App\Filament\Pembeli\Resources\PesananResource\Pages\ListPesanans::route('/'),
        ];
    }

    public static function canCreate(): bool { return false; }
}
