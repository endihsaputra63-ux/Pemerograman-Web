<?php

namespace App\Filament\Gudang\Resources\RestockResource\Pages;

use App\Filament\Gudang\Resources\RestockResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditRestock extends EditRecord
{
    protected static string $resource = RestockResource::class;
    protected function getHeaderActions(): array { return [DeleteAction::make()]; }
}
