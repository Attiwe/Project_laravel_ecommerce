<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ReviewResource\Pages;
use App\Models\Review;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ReviewResource extends Resource
{
    protected static ?string $model = Review::class;

    protected static ?string $navigationIcon = 'heroicon-o-star';

    public static function getNavigationGroup(): ?string { return __('admin.groups.catalog'); }
    public static function getNavigationLabel(): string { return __('admin.resources.review.plural'); }
    public static function getModelLabel(): string { return __('admin.resources.review.label'); }
    public static function getPluralModelLabel(): string { return __('admin.resources.review.plural'); }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Section::make(__('admin.sections.review'))->schema([
                Select::make('product_id')->label(__('admin.fields.product'))->relationship('product', 'name')->searchable()->required(),
                Select::make('user_id')->label(__('admin.fields.customer'))->relationship('user', 'name')->searchable()->required(),
                Select::make('rating')->label(__('admin.fields.rating'))->options([1 => '1', 2 => '2', 3 => '3', 4 => '4', 5 => '5'])->required(),
                TextInput::make('title')->label(__('admin.fields.title'))->maxLength(150),
                Textarea::make('comment')->label(__('admin.fields.comment'))->columnSpanFull(),
                Toggle::make('is_verified_purchase')->label(__('admin.fields.is_verified_purchase')),
                Toggle::make('is_approved')->label(__('admin.fields.is_approved'))->default(true),
            ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('product.name')->label(__('admin.fields.product'))->searchable()->limit(30),
            TextColumn::make('user.name')->label(__('admin.fields.customer'))->searchable(),
            TextColumn::make('rating')->label(__('admin.fields.rating'))->sortable()->suffix(' / 5')->badge(),
            TextColumn::make('title')->label(__('admin.fields.title'))->limit(30),
            IconColumn::make('is_verified_purchase')->label(__('admin.fields.is_verified_purchase'))->boolean(),
            IconColumn::make('is_approved')->label(__('admin.fields.is_approved'))->boolean(),
            TextColumn::make('created_at')->label(__('admin.fields.created_at'))->dateTime()->sortable(),
        ])->actions([
            Tables\Actions\EditAction::make(),
            Tables\Actions\DeleteAction::make(),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListReviews::route('/'),
            'create' => Pages\CreateReview::route('/create'),
            'edit' => Pages\EditReview::route('/{record}/edit'),
        ];
    }
}
