<?php

namespace App\Filament\Resources\Suppliers\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class SupplierForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nama_supplier')
                    ->label('Nama Supplier')
                    ->required(),
                
                // TAMBAHKAN INI! (pastikan ada no_telepon ada dan required!)
                TextInput::make('no_telepon')
                    ->label('No. Telepon')
                    ->required()
                    ->tel()
                    ->maxLength(20),
                
                TextInput::make('alamat')
                    ->label('Alamat')
                    ->required(),
            ]);
    }
}