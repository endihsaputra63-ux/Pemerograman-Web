<?php

namespace App\Filament\Pembeli\Resources;

use App\Models\Wishlist;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Actions\DeleteAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class WishlistResource extends Resource
{
    protected static ?string $model = Wishlist::class;

    public static function getNavigationIcon(): string|\BackedEnum|null { return 'heroicon-o-heart'; }
    public static function getNavigationLabel(): string { return 'Wishlist'; }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('id_user', Auth::id())->with('produk.kategoriProduk');
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('produk.nama_produk')->label('Produk')->searchable(),
                TextColumn::make('produk.kategoriProduk.nama_kategori')->label('Kategori')->badge(),
                TextColumn::make('produk.harga_jual')->label('Harga')->money('IDR'),
                TextColumn::make('produk.stok')->label('Stok')->badge()->color(fn($state)=>$state > 0 ? 'success' : 'danger'),
                TextColumn::make('created_at')->label('Ditambahkan')->since(),
            ])
            ->recordActions([DeleteAction::make()->label('Hapus')]);
    }

    public static function getPages(): array
    {
        return [
            'index' => \App\Filament\Pembeli\Resources\WishlistResource\Pages\ListWishlists::route('/'),
        ];
    }

    public static function canCreate(): bool { return false; }
}
