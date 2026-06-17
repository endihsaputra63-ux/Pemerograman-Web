<?php

namespace App\Filament\Resources\Produks\Schemas;

use Filament\Forms\Components\Select; // TAMBAHKAN INI!
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ProdukForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nama_produk')
                    ->label('Nama Produk')
                    ->required(),

                // UBAH INI DARI TextInput JADI Select!
                Select::make('id_kategori')
                    ->label('Kategori')
                    ->relationship('kategoriProduk', 'nama_kategori')
                    ->searchable()
                    ->preload()
                    ->required(),

                TextInput::make('satuan')
                    ->label('Satuan')
                    ->required(),

                TextInput::make('harga_jual')
                    ->label('Harga Jual')
                    ->required()
                    ->numeric(),

                TextInput::make('stok')
                    ->label('Stok')
                    ->required()
                    ->numeric(),

                TextInput::make('stok_minimum')
                    ->label('Stok Minimum')
                    ->required()
                    ->numeric(),

                // UBAH INI JUGA DARI TextInput JADI Select!
                Select::make('id_supplier')
                    ->label('Supplier')
                    ->relationship('supplier', 'nama_supplier')
                    ->searchable()
                    ->preload()
                    ->required(),
            ]);
    }
}