<?php
namespace App\Filament\Admin\Resources\KategoriProdukResource\Pages;
use App\Filament\Admin\Resources\KategoriProdukResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
class ListKategoriProduks extends ListRecords {
    protected static string $resource = KategoriProdukResource::class;
    protected function getHeaderActions(): array { return [CreateAction::make()]; }
}
