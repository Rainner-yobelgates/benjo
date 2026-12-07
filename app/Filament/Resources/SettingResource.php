<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SettingResource\Pages;
use App\Models\Setting;
use App\Support\ShopLogo;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Model;

class SettingResource extends Resource
{
    protected static ?string $model = Setting::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-cog';

    protected static ?string $navigationLabel = 'Pengaturan';

    protected static ?string $modelLabel = 'Setting';

    protected static ?string $pluralModelLabel = 'Setting';

    protected static ?int $navigationSort = 92;

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->schema([
                        TextInput::make('shop_name')
                            ->label('Nama Bengkel')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('phone_number')
                            ->label('Nomor Telepon')
                            ->tel()
                            ->maxLength(255),
                        FileUpload::make('logo')
                            ->label('Logo')
                            ->disk('public')
                            ->directory('settings')
                            ->visibility('public')
                            ->acceptedFileTypes(['image/png', 'image/jpeg', 'image/webp'])
                            ->rules(['extensions:png,jpg,jpeg,webp', 'dimensions:max_width=2048,max_height=2048'])
                            ->maxSize(2048)
                            ->preventFilePathTampering()
                            ->saveUploadedFileUsing(ShopLogo::store(...))
                            ->imageEditor()
                            ->openable()
                            ->downloadable(),
                        Textarea::make('address')
                            ->label('Alamat')
                            ->rows(4)
                            ->columnSpanFull(),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
            ]);
    }

    /**
     * @return array<string, string>
     */
    public static function getPages(): array
    {
        return [
            'index' => Pages\RedirectSetting::route('/'),
            'edit' => Pages\EditSetting::route('/{record}/edit'),
        ];
    }
}
