<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Models\User;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Spatie\Permission\Models\Role;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-users';

    protected static ?string $navigationLabel = 'Pekerja';

    protected static ?string $modelLabel = 'Pekerja';

    protected static ?string $pluralModelLabel = 'Pekerja';

    protected static ?int $navigationSort = 90;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Data Pekerja')
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama Pekerja')
                            ->required()
                            ->maxLength(255)
                            ->unique('users', 'name', ignoreRecord: true),
                        TextInput::make('password')
                            ->label('Password')
                            ->password()
                            ->revealable()
                            ->helperText('Ditentukan saat pekerja baru dibuat. Untuk mengubah password, hapus dan buat ulang pekerja ini.')
                            ->hiddenOn('edit')
                            ->required(),
                        Select::make('role_id')
                            ->label('Role')
                            ->options(fn (): array => Role::query()
                                ->orderBy('name')
                                ->pluck('name', 'id')
                                ->all())
                            ->afterStateHydrated(function (Select $component, ?User $record): void {
                                $component->state($record?->roles()->value('id'));
                            })
                            ->searchable()
                            ->preload()
                            ->required(),
                        TextInput::make('commission_percent')
                            ->label('Persen Komisi')
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(100)
                            ->suffix('%')
                            ->helperText('Persentase komisi, dibagi dari total pemasukan transaksi.')
                            ->default(0)
                            ->dehydrated(),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nama Pekerja')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('roles.name')
                    ->label('Roles')
                    ->badge()
                    ->color('gray'),
                TextColumn::make('commission_percent')
                    ->label('Persentase Komisi')
                    ->suffix('%')
                    ->placeholder('-')
                    ->toggleable(),
                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordActions([
                EditAction::make()->iconButton()->tooltip('Ubah'),
                DeleteAction::make()->iconButton()->tooltip('Hapus'),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }

    public static function syncRole(User $user, int|string $roleId): void
    {
        $role = Role::query()->findOrFail($roleId);

        $user->syncRoles([$role]);
    }
}
