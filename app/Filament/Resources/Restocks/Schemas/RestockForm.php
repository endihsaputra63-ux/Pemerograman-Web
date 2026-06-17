<?php

namespace App\Filament\Resources\Restocks\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class RestockForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('id_produk')
                    ->required()
                    ->numeric(),
                TextInput::make('id_supplier')
                    ->required()
                    ->numeric(),
                TextInput::make('id_user')
                    ->required()
                    ->numeric(),
                TextInput::make('jumlah')
                    ->required()
                    ->numeric(),
                DateTimePicker::make('tanggal')
                    ->required(),
            ]);
    }
}
