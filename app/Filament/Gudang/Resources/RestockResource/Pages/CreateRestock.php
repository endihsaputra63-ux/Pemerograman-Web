<?php

namespace App\Filament\Gudang\Resources\RestockResource\Pages;

use App\Filament\Gudang\Resources\RestockResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateRestock extends CreateRecord
{
    protected static string $resource = RestockResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['id_user'] = Auth::id();
        return $data;
    }
}
