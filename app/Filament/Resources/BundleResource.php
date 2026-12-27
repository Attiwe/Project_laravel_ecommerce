<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BundleResource\Pages;
use App\Models\Bundle;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class BundleResource extends Resource
{
    protected static ?string $model = Bundle::class;

    protected static ?string $navigationIcon = 'heroicon-o-gift';

    public static function getNavigationGroup(): ?string { return __('admin.groups.marketing'); }
    public static function getNavigationLabel(): string { return __('admin.resources.bundle.plural'); }
    public static function getModelLabel(): string { return __('admin.resources.bundle.label'); }
    public static function getPluralModelLabel(): string { return __('admin.resources.bundle.plural'); }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Section::make(__('admin.sections.bundle'))->schema([
                TextInput::make('name')->label(__('admin.fields.name'))->required()->live(onBlur: true)
                    ->afterStateUpdated(fn (string $op, $state, Set $set) => $op === 'create' ? $set('slug', Str::slug($state)) : null),
                TextInput::make('name_ar')->label(__('admin.fields.name_ar')),
                TextInput::make('slug')->label(__('admin.fields.slug'))->required()->unique(ignoreRecord: true),
                TextInput::make('sort_order')->label(__('admin.fields.sort_order'))->numeric()->default(0),
                TextInput::make('original_price')->label(__('admin.fields.original_price'))->numeric()->prefix('EGP')->required(),
                TextInput::make('bundle_price')->label(__('admin.fields.bundle_price'))->numeric()->prefix('EGP')->required(),
                Textarea::make('description')->label(__('admin.fields.description'))->columnSpanFull(),
                Textarea::make('description_ar')->label(__('admin.fields.description_ar'))->columnSpanFull(),
                FileUpload::make('image')->label(__('admin.fields.image'))->image()->directory('bundles')->columnSpanFull(),
                Toggle::make('is_featured')->label(__('admin.fields.is_featured'))->default(false),
                Toggle::make('is_active')->label(__('admin.fields.is_active'))->default(true),
            ])->columns(2),
            Section::make(__('admin.sections.included_products'))->schema([
                Repeater::make('items')->relationship()->schema([
                    Select::make('product_id')->label(__('admin.fields.product'))->relationship('product', 'name')->searchable()->preload()->required()->columnSpan(8),
                    TextInput::make('quantity')->label(__('admin.fields.quantity'))->numeric()->minValue(1)->default(1)->required()->columnSpan(4),
                ])->columns(12),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('name')->label(__('admin.fields.name'))->searchable()->sortable(),
            TextColumn::make('original_price')->label(__('admin.fields.original_price'))->money('EGP'),
            TextColumn::make('bundle_price')->label(__('admin.fields.bundle_price'))->money('EGP')->sortable(),
            TextColumn::make('discount_percentage')->label(__('admin.fields.discount_percentage'))->suffix('%')->badge()->color('success'),
            IconColumn::make('is_featured')->label(__('admin.fields.is_featured'))->boolean(),
            IconColumn::make('is_active')->label(__('admin.fields.is_active'))->boolean(),
        ])->actions([
            Tables\Actions\EditAction::make(),
            Tables\Actions\DeleteAction::make(),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBundles::route('/'),
            'create' => Pages\CreateBundle::route('/create'),
            'edit' => Pages\EditBundle::route('/{record}/edit'),
        ];
    }
}
