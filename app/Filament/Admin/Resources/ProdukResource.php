<?php

namespace App\Filament\Admin\Resources;

use App\Models\Produk;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ProdukResource extends Resource
{
    protected static ?string $model = Produk::class;

    public static function getNavigationIcon(): string|\BackedEnum|null { return 'heroicon-o-cube'; }
    public static function getNavigationLabel(): string { return 'Produk'; }
    public static function getNavigationGroup(): ?string { return 'Manajemen Toko'; }
    public static function getNavigationSort(): ?int { return 1; }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('nama_produk')->label('Nama Produk')->required(),
            Select::make('id_kategori')->label('Kategori')->relationship('kategoriProduk', 'nama_kategori')->searchable()->preload()->required(),
            TextInput::make('satuan')->required(),
            TextInput::make('harga_jual')->label('Harga Jual')->required()->numeric()->prefix('Rp'),
            TextInput::make('stok')->required()->numeric(),
            TextInput::make('stok_minimum')->label('Stok Minimum')->required()->numeric(),
            Select::make('id_supplier')->label('Supplier')->relationship('supplier', 'nama_supplier')->searchable()->preload()->required(),
            FileUpload::make('gambar')
                ->label('Foto Produk')
                ->image()
                ->directory('produk')
                ->imageResizeMode('cover')
                ->imageCropAspectRatio('1:1')
                ->imageResizeTargetWidth('500')
                ->imageResizeTargetHeight('500')
                ->nullable(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('gambar')->label('Foto')->circular()->defaultImageUrl(url('/images/placeholder.png')),
                TextColumn::make('nama_produk')->label('Produk')->searchable()->sortable(),
                TextColumn::make('kategoriProduk.nama_kategori')->label('Kategori')->badge()->sortable(),
                TextColumn::make('harga_jual')->label('Harga')->money('IDR')->sortable(),
                TextColumn::make('stok')->sortable()->color(fn(Produk $record): string => $record->stok <= $record->stok_minimum ? 'danger' : 'success')->badge(),
                TextColumn::make('stok_minimum')->label('Min'),
                TextColumn::make('supplier.nama_supplier')->label('Supplier'),
            ])
            ->filters([
                SelectFilter::make('id_kategori')->label('Kategori')->relationship('kategoriProduk', 'nama_kategori'),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index' => \App\Filament\Admin\Resources\ProdukResource\Pages\ListProduks::route('/'),
            'create' => \App\Filament\Admin\Resources\ProdukResource\Pages\CreateProduk::route('/create'),
            'edit' => \App\Filament\Admin\Resources\ProdukResource\Pages\EditProduk::route('/{record}/edit'),
        ];
    }
}
