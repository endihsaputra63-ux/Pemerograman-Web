<?php

namespace App\Filament\Kasir\Resources\TransaksiResource\Pages;

use App\Filament\Kasir\Resources\TransaksiResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateTransaksi extends CreateRecord
{
    protected static string $resource = TransaksiResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['id_kasir'] = Auth::id();
        return $data;
    }
}
