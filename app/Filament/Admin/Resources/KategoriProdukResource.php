<?php

namespace App\Filament\Admin\Resources;

use App\Models\KategoriProduk;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class KategoriProdukResource extends Resource
{
    protected static ?string $model = KategoriProduk::class;

    public static function getNavigationIcon(): string|\BackedEnum|null { return 'heroicon-o-tag'; }
    public static function getNavigationLabel(): string { return 'Kategori Produk'; }
    public static function getNavigationGroup(): ?string { return 'Manajemen Toko'; }
    public static function getNavigationSort(): ?int { return 2; }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('nama_kategori')->label('Nama Kategori')->required()->maxLength(255),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nama_kategori')->label('Kategori')->searchable()->sortable(),
                TextColumn::make('produk_count')->counts('produk')->label('Jumlah Produk')->badge()->color('info'),
                TextColumn::make('created_at')->dateTime('d M Y')->sortable(),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index' => \App\Filament\Admin\Resources\KategoriProdukResource\Pages\ListKategoriProduks::route('/'),
            'create' => \App\Filament\Admin\Resources\KategoriProdukResource\Pages\CreateKategoriProduk::route('/create'),
            'edit' => \App\Filament\Admin\Resources\KategoriProdukResource\Pages\EditKategoriProduk::route('/{record}/edit'),
        ];
    }
}
