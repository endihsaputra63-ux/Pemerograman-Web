<?php

namespace App\Filament\Admin\Resources;

use App\Models\User;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    public static function getNavigationIcon(): string|\BackedEnum|null { return 'heroicon-o-users'; }
    public static function getNavigationLabel(): string { return 'Kelola User'; }
    public static function getNavigationGroup(): ?string { return 'Sistem'; }
    public static function getNavigationSort(): ?int { return 1; }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            FileUpload::make('avatar')
                ->label('Foto Profil')
                ->image()
                ->avatar()
                ->directory('avatars')
                ->nullable(),
            TextInput::make('nama')->label('Nama Lengkap')->required()->maxLength(255),
            TextInput::make('email')->email()->required()->unique(ignoreRecord: true),
            TextInput::make('password')->password()->required(fn(string $operation): bool => $operation === 'create')->dehydrated(fn(?string $state) => filled($state)),
            Select::make('id_roles')->label('Role')->relationship('role', 'nama_role')->required()->preload(),
            Select::make('status')->options(['aktif'=>'Aktif','nonaktif'=>'Nonaktif'])->default('aktif')->required(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('avatar')->label('Foto')->circular(),
                TextColumn::make('nama')->searchable()->sortable(),
                TextColumn::make('email')->searchable(),
                TextColumn::make('role.nama_role')->label('Role')->badge()->color(fn(string $state): string => match($state){'admin'=>'danger','manajer'=>'info','staff_kasir'=>'success','staff_gudang'=>'warning','pembeli'=>'primary',default=>'gray'}),
                TextColumn::make('status')->badge()->color(fn(string $state): string => $state === 'aktif' ? 'success' : 'danger'),
                TextColumn::make('created_at')->label('Terdaftar')->dateTime('d M Y')->sortable(),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index' => \App\Filament\Admin\Resources\UserResource\Pages\ListUsers::route('/'),
            'create' => \App\Filament\Admin\Resources\UserResource\Pages\CreateUser::route('/create'),
            'edit' => \App\Filament\Admin\Resources\UserResource\Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
