<?php

namespace App\Filament\Admin\Resources;

use App\Models\Supplier;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SupplierResource extends Resource
{
    protected static ?string $model = Supplier::class;

    public static function getNavigationIcon(): string|\BackedEnum|null { return 'heroicon-o-truck'; }
    public static function getNavigationLabel(): string { return 'Supplier'; }
    public static function getNavigationGroup(): ?string { return 'Manajemen Toko'; }
    public static function getNavigationSort(): ?int { return 3; }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('nama_supplier')->label('Nama Supplier')->required(),
            TextInput::make('no_telepon')->label('No. Telepon')->required()->tel(),
            Textarea::make('alamat')->label('Alamat')->required()->rows(3),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nama_supplier')->label('Nama')->searchable()->sortable(),
                TextColumn::make('no_telepon')->label('Telepon'),
                TextColumn::make('alamat')->label('Alamat')->limit(40),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index' => \App\Filament\Admin\Resources\SupplierResource\Pages\ListSuppliers::route('/'),
            'create' => \App\Filament\Admin\Resources\SupplierResource\Pages\CreateSupplier::route('/create'),
            'edit' => \App\Filament\Admin\Resources\SupplierResource\Pages\EditSupplier::route('/{record}/edit'),
        ];
    }
}
