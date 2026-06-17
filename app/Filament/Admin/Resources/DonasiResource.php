<?php

namespace App\Filament\Admin\Resources;

use App\Models\Donasi;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\DateTimePicker;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class DonasiResource extends Resource
{
    protected static ?string $model = Donasi::class;

    public static function getNavigationIcon(): string|\BackedEnum|null { return 'heroicon-o-heart'; }
    public static function getNavigationLabel(): string { return 'Donasi Palestina'; }
    public static function getNavigationGroup(): ?string { return 'Konten'; }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('nama_donatur')->required(),
            TextInput::make('email')->email(),
            TextInput::make('jumlah')->numeric()->required()->prefix('Rp'),
            Select::make('metode_bayar')->options(['transfer'=>'Transfer','qris'=>'QRIS','ewallet'=>'E-Wallet'])->required(),
            Select::make('status')->options(['pending'=>'Pending','berhasil'=>'Berhasil','gagal'=>'Gagal'])->required(),
            Textarea::make('pesan')->rows(3),
            DateTimePicker::make('tanggal')->default(now()),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nama_donatur')->searchable(),
                TextColumn::make('jumlah')->money('IDR')->sortable(),
                TextColumn::make('metode_bayar')->badge(),
                TextColumn::make('status')->badge()->color(fn($state)=>match($state){'berhasil'=>'success','pending'=>'warning','gagal'=>'danger',default=>'gray'}),
                TextColumn::make('tanggal')->dateTime('d M Y')->sortable(),
            ])
            ->defaultSort('tanggal', 'desc')
            ->filters([SelectFilter::make('status')->options(['pending'=>'Pending','berhasil'=>'Berhasil','gagal'=>'Gagal'])])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => \App\Filament\Admin\Resources\DonasiResource\Pages\ListDonasis::route('/'),
            'create' => \App\Filament\Admin\Resources\DonasiResource\Pages\CreateDonasi::route('/create'),
            'edit' => \App\Filament\Admin\Resources\DonasiResource\Pages\EditDonasi::route('/{record}/edit'),
        ];
    }
}
