<?php
namespace App\Filament\Admin\Resources\KategoriProdukResource\Pages;
use App\Filament\Admin\Resources\KategoriProdukResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
class EditKategoriProduk extends EditRecord {
    protected static string $resource = KategoriProdukResource::class;
    protected function getHeaderActions(): array { return [DeleteAction::make()]; }
}
