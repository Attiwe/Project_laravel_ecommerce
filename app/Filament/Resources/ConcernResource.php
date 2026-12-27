<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ConcernResource\Pages;
use App\Models\Concern;
use Filament\Forms\Components\FileUpload;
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

class ConcernResource extends Resource
{
    protected static ?string $model = Concern::class;

    protected static ?string $navigationIcon = 'heroicon-o-sparkles';

    public static function getNavigationGroup(): ?string { return __('admin.groups.catalog'); }
    public static function getNavigationLabel(): string { return __('admin.resources.concern.plural'); }
    public static function getModelLabel(): string { return __('admin.resources.concern.label'); }
    public static function getPluralModelLabel(): string { return __('admin.resources.concern.plural'); }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Section::make(__('admin.sections.concern'))->schema([
                TextInput::make('name')->label(__('admin.fields.name'))->required()->live(onBlur: true)
                    ->afterStateUpdated(fn (string $op, $state, Set $set) => $op === 'create' ? $set('slug', Str::slug($state)) : null),
                TextInput::make('name_ar')->label(__('admin.fields.name_ar')),
                TextInput::make('slug')->label(__('admin.fields.slug'))->required()->unique(ignoreRecord: true),
                Select::make('group')->label(__('admin.fields.group'))->options(__('admin.groups_options'))->default('skin')->required(),
                TextInput::make('sort_order')->label(__('admin.fields.sort_order'))->numeric()->default(0),
                Toggle::make('is_active')->label(__('admin.fields.is_active'))->default(true),
                Textarea::make('description')->label(__('admin.fields.description'))->columnSpanFull(),
                FileUpload::make('image')->label(__('admin.fields.image'))->image()->directory('concerns')->columnSpanFull(),
            ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('name')->label(__('admin.fields.name'))->searchable()->sortable(),
            TextColumn::make('name_ar')->label(__('admin.fields.name_ar'))->searchable(),
            TextColumn::make('group')->label(__('admin.fields.group'))->formatStateUsing(fn (string $state) => __('admin.groups_options.'.$state))->badge()->sortable(),
            TextColumn::make('products_count')->counts('products')->label(__('admin.fields.products_count')),
            IconColumn::make('is_active')->label(__('admin.fields.is_active'))->boolean(),
        ])->actions([
            Tables\Actions\EditAction::make(),
            Tables\Actions\DeleteAction::make(),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListConcerns::route('/'),
            'create' => Pages\CreateConcern::route('/create'),
            'edit' => Pages\EditConcern::route('/{record}/edit'),
        ];
    }
}
