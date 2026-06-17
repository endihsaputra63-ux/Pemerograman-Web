<?php

namespace App\Filament\Gudang\Resources;

use App\Models\Restock;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class RestockResource extends Resource
{
    protected static ?string $model = Restock::class;

    public static function getNavigationIcon(): string|\BackedEnum|null { return 'heroicon-o-arrow-down-tray'; }
    public static function getNavigationLabel(): string { return 'Barang Masuk'; }
    public static function getNavigationGroup(): ?string { return 'Stok & Gudang'; }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('id_produk')->label('Produk')->relationship('produk', 'nama_produk')->preload()->required(),
            Select::make('id_supplier')->label('Supplier')->relationship('supplier', 'nama_supplier')->preload()->required(),
            TextInput::make('jumlah')->label('Jumlah')->required()->numeric()->minValue(1),
            DateTimePicker::make('tanggal')->required()->default(now()),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('produk.nama_produk')->label('Produk')->searchable()->sortable(),
                TextColumn::make('supplier.nama_supplier')->label('Supplier'),
                TextColumn::make('jumlah')->badge()->color('success'),
                TextColumn::make('user.nama')->label('Oleh'),
                TextColumn::make('tanggal')->dateTime('d M Y H:i')->sortable(),
            ])
            ->defaultSort('tanggal', 'desc')
            ->recordActions([EditAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index' => \App\Filament\Gudang\Resources\RestockResource\Pages\ListRestocks::route('/'),
            'create' => \App\Filament\Gudang\Resources\RestockResource\Pages\CreateRestock::route('/create'),
            'edit' => \App\Filament\Gudang\Resources\RestockResource\Pages\EditRestock::route('/{record}/edit'),
        ];
    }
}
