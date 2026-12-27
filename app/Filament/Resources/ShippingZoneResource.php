<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ShippingZoneResource\Pages;
use App\Models\ShippingZone;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ShippingZoneResource extends Resource
{
    protected static ?string $model = ShippingZone::class;

    protected static ?string $navigationIcon = 'heroicon-o-truck';

    public static function getNavigationGroup(): ?string { return __('admin.groups.sales'); }
    public static function getNavigationLabel(): string { return __('admin.resources.shipping_zone.plural'); }
    public static function getModelLabel(): string { return __('admin.resources.shipping_zone.label'); }
    public static function getPluralModelLabel(): string { return __('admin.resources.shipping_zone.plural'); }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Section::make(__('admin.sections.shipping_zone'))->schema([
                TextInput::make('governorate')->label(__('admin.fields.governorate'))->required()->maxLength(100)->unique(ignoreRecord: true),
                TextInput::make('governorate_ar')->label(__('admin.fields.governorate_ar'))->maxLength(100),
                TextInput::make('shipping_fee')->label(__('admin.fields.shipping_amount'))->numeric()->minValue(0)->prefix('EGP')->required(),
                TextInput::make('free_shipping_threshold')->label(__('admin.fields.free_shipping_threshold'))->numeric()->minValue(0)->prefix('EGP'),
                TextInput::make('estimated_days')->label(__('admin.fields.estimated_days'))->placeholder('2-3 days')->maxLength(50),
                Toggle::make('is_active')->label(__('admin.fields.is_active'))->default(true),
            ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('governorate')->label(__('admin.fields.governorate'))->searchable()->sortable(),
            TextColumn::make('governorate_ar')->label(__('admin.fields.governorate_ar'))->searchable(),
            TextColumn::make('shipping_fee')->label(__('admin.fields.shipping_amount'))->money('EGP')->sortable(),
            TextColumn::make('free_shipping_threshold')->label(__('admin.fields.free_shipping_threshold'))->money('EGP')->placeholder('—'),
            TextColumn::make('estimated_days')->label(__('admin.fields.estimated_days')),
            IconColumn::make('is_active')->label(__('admin.fields.is_active'))->boolean(),
        ])->actions([
            Tables\Actions\EditAction::make(),
            Tables\Actions\DeleteAction::make(),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListShippingZones::route('/'),
            'create' => Pages\CreateShippingZone::route('/create'),
            'edit' => Pages\EditShippingZone::route('/{record}/edit'),
        ];
    }
}
