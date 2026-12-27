<?php

namespace App\Filament\Resources;

use App\Filament\Resources\NewsletterSubscriberResource\Pages;
use App\Models\NewsletterSubscriber;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class NewsletterSubscriberResource extends Resource
{
    protected static ?string $model = NewsletterSubscriber::class;

    protected static ?string $navigationIcon = 'heroicon-o-envelope';

    public static function getNavigationGroup(): ?string { return __('admin.groups.marketing'); }
    public static function getNavigationLabel(): string { return __('admin.resources.newsletter.plural'); }
    public static function getModelLabel(): string { return __('admin.resources.newsletter.label'); }
    public static function getPluralModelLabel(): string { return __('admin.resources.newsletter.plural'); }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function table(Table $table): Table
    {
        return $table->defaultSort('subscribed_at', 'desc')->columns([
            TextColumn::make('email')->label(__('admin.fields.email'))->searchable()->copyable(),
            TextColumn::make('welcome_coupon_code')->label(__('admin.fields.welcome_coupon'))->badge(),
            IconColumn::make('is_active')->label(__('admin.fields.is_active'))->boolean(),
            TextColumn::make('subscribed_at')->label(__('admin.fields.subscribed_at'))->dateTime()->sortable(),
        ])->actions([
            Tables\Actions\DeleteAction::make(),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListNewsletterSubscribers::route('/'),
        ];
    }
}
