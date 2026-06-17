<?php

namespace App\Filament\Admin\Resources;

use App\Models\Transaksi;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class TransaksiResource extends Resource
{
    protected static ?string $model = Transaksi::class;

    public static function getNavigationIcon(): string|\BackedEnum|null { return 'heroicon-o-banknotes'; }
    public static function getNavigationLabel(): string { return 'Transaksi'; }
    public static function getNavigationGroup(): ?string { return 'Transaksi'; }
    public static function getNavigationSort(): ?int { return 1; }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('id_user')->label('Pembeli')->relationship('user', 'nama')->searchable()->preload()->required(),
            Select::make('id_kasir')->label('Kasir')->relationship('kasir', 'nama')->searchable()->preload(),
            DateTimePicker::make('tanggal')->required()->default(now()),
            TextInput::make('total_harga')->label('Total Harga')->required()->numeric()->prefix('Rp'),
            Select::make('status')->options(['pending'=>'Pending','diproses'=>'Diproses','lunas'=>'Lunas','batal'=>'Batal'])->required()->default('pending'),
            Select::make('metode_bayar')->label('Metode Bayar')->options(['tunai'=>'Tunai','transfer'=>'Transfer Bank','qris'=>'QRIS'])->required(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id_transaksi')->label('#ID')->sortable(),
                TextColumn::make('user.nama')->label('Pembeli')->searchable(),
                TextColumn::make('kasir.nama')->label('Kasir')->default('-'),
                TextColumn::make('tanggal')->dateTime('d M Y H:i')->sortable(),
                TextColumn::make('total_harga')->label('Total')->money('IDR')->sortable(),
                TextColumn::make('status')->badge()->color(fn(string $state): string => match($state){'lunas'=>'success','pending'=>'warning','diproses'=>'info','batal'=>'danger',default=>'gray'}),
                TextColumn::make('metode_bayar')->label('Metode')->badge(),
            ])
            ->defaultSort('tanggal', 'desc')
            ->filters([SelectFilter::make('status')->options(['pending'=>'Pending','diproses'=>'Diproses','lunas'=>'Lunas','batal'=>'Batal'])])
            ->recordActions([EditAction::make(), DeleteAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index' => \App\Filament\Admin\Resources\TransaksiResource\Pages\ListTransaksis::route('/'),
            'create' => \App\Filament\Admin\Resources\TransaksiResource\Pages\CreateTransaksi::route('/create'),
            'edit' => \App\Filament\Admin\Resources\TransaksiResource\Pages\EditTransaksi::route('/{record}/edit'),
        ];
    }
}
