<?php

namespace App\Filament\Resources;

use App\Filament\Resources\StoreSettingResource\Pages;
use App\Models\StoreSetting;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class StoreSettingResource extends Resource
{
    protected static ?string $model = StoreSetting::class;

    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';

    public static function getNavigationGroup(): ?string { return __('admin.groups.settings'); }
    public static function getNavigationLabel(): string { return __('admin.resources.store_setting.plural'); }
    public static function getModelLabel(): string { return __('admin.resources.store_setting.label'); }
    public static function getPluralModelLabel(): string { return __('admin.resources.store_setting.plural'); }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Section::make(__('admin.sections.store_setting'))->schema([
                TextInput::make('key')->label(__('admin.fields.key'))->required()->unique(ignoreRecord: true),
                TextInput::make('label')->label(__('admin.fields.label')),
                TextInput::make('group')->label(__('admin.fields.group'))->default('general'),
                TextInput::make('value')->label(__('admin.fields.value'))->required()->columnSpanFull(),
            ])->columns(3),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('label')->label(__('admin.fields.label'))->searchable(),
            TextColumn::make('key')->label(__('admin.fields.key'))->searchable(),
            TextColumn::make('value')->label(__('admin.fields.value'))->limit(40),
            TextColumn::make('group')->label(__('admin.fields.group'))->badge(),
        ])->actions([
            Tables\Actions\EditAction::make(),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListStoreSettings::route('/'),
            'create' => Pages\CreateStoreSetting::route('/create'),
            'edit' => Pages\EditStoreSetting::route('/{record}/edit'),
        ];
    }
}
