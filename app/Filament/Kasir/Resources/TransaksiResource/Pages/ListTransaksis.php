<?php

namespace App\Filament\Kasir\Resources\TransaksiResource\Pages;

use App\Filament\Kasir\Resources\TransaksiResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTransaksis extends ListRecords
{
    protected static string $resource = TransaksiResource::class;
    protected function getHeaderActions(): array { return [CreateAction::make()->label('Transaksi Baru')]; }
}
