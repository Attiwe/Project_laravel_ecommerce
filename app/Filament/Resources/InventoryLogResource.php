<?php

namespace App\Filament\Resources;

use App\Filament\Resources\InventoryLogResource\Pages;
use App\Models\InventoryLog;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class InventoryLogResource extends Resource
{
    protected static ?string $model = InventoryLog::class;

    protected static ?string $navigationIcon = 'heroicon-o-archive-box';

    public static function getNavigationGroup(): ?string { return __('admin.groups.catalog'); }
    public static function getNavigationLabel(): string { return __('admin.resources.inventory_log.plural'); }
    public static function getModelLabel(): string { return __('admin.resources.inventory_log.label'); }
    public static function getPluralModelLabel(): string { return __('admin.resources.inventory_log.plural'); }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('product.name')->label(__('admin.fields.product'))->searchable()->limit(35),
                TextColumn::make('type')->label(__('admin.fields.type'))->formatStateUsing(fn (string $state) => __('admin.inventory_types.'.$state))->badge(),
                TextColumn::make('quantity_change')->label(__('admin.fields.quantity_change'))->badge()->color(fn (int $state): string => $state >= 0 ? 'success' : 'danger'),
                TextColumn::make('stock_before')->label(__('admin.fields.stock_before')),
                TextColumn::make('stock_after')->label(__('admin.fields.stock_after')),
                TextColumn::make('user.name')->label(__('admin.fields.by'))->placeholder('—'),
                TextColumn::make('reason')->label(__('admin.fields.reason'))->limit(40),
                TextColumn::make('created_at')->label(__('admin.fields.created_at'))->dateTime()->sortable(),
            ])
            ->filters([
                SelectFilter::make('type')->label(__('admin.fields.type'))->options(__('admin.inventory_types')),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListInventoryLogs::route('/'),
        ];
    }
}
