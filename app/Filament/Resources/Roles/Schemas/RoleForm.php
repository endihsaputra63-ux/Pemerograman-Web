<?php

namespace App\Filament\Resources\Roles\Schemas;

use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class RoleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('nama_role')
                    ->options([
            'admin' => 'Admin',
            'manajer' => 'Manajer',
            'staff_kasir' => 'Staff kasir',
            'staff_gudang' => 'Staff gudang',
            'pembeli' => 'Pembeli',
        ])
                    ->required(),
            ]);
    }
}
