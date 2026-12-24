<?php

namespace App\Filament\Widgets;

use App\Models\Product;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class InventoryWatchlist extends TableWidget
{
    protected static ?string $heading = 'Inventory watchlist';
    protected static ?int $sort = 3;
    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(Product::query()->with(['category', 'brand'])->where('is_active', true)->where('in_stock', '<=', 5)->orderBy('in_stock'))
            ->defaultPaginationPageOption(5)
            ->columns([
                Tables\Columns\TextColumn::make('name')->label('Product')->searchable()->limit(35),
                Tables\Columns\TextColumn::make('category.name')->label('Category'),
                Tables\Columns\TextColumn::make('brand.name')->label('Brand'),
                Tables\Columns\TextColumn::make('in_stock')->label('Remaining units')->badge()
                    ->color(fn (int $state): string => $state === 0 ? 'danger' : 'warning'),
                Tables\Columns\TextColumn::make('expiry_date')->label('Expiry date')->date()->placeholder('Not set'),
            ])
            ->emptyStateHeading('Inventory looks healthy')
            ->emptyStateDescription('No active products are at or below five units.');
    }
}
