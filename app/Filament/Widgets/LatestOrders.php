<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\OrderResource;
use App\Models\Order;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class LatestOrders extends BaseWidget
{
    protected int|string|array $columnSpan = 'full';

    protected static ?int $sort = 2;

    protected function getTableHeading(): ?string
    {
        return __('admin.widgets.latest_orders');
    }

    public function table(Table $table): Table
    {
        $statusOptions = [
            Order::STATUS_NEW => __('admin.statuses.new'),
            Order::STATUS_PROCESSING => __('admin.statuses.processing'),
            Order::STATUS_SHIPPED => __('admin.statuses.shipped'),
            Order::STATUS_DELIVERED => __('admin.statuses.deliverd'),
            Order::STATUS_CANCELED => __('admin.statuses.canceled'),
        ];

        return $table
            ->query(OrderResource::getEloquentQuery())
            ->defaultPaginationPageOption(6)
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('id')->label(__('admin.fields.id'))->sortable(),
                TextColumn::make('user.name')->label(__('admin.fields.customer'))->searchable()->sortable(),
                TextColumn::make('grand_total')->label(__('admin.fields.grand_total'))->sortable()->money('EGP'),
                TextColumn::make('payment_method')
                    ->label(__('admin.fields.payment_method'))
                    ->formatStateUsing(fn (string $state): string => __('admin.payment_methods.'.$state))
                    ->searchable(),
                TextColumn::make('payment_status')
                    ->label(__('admin.fields.payment_status'))
                    ->formatStateUsing(fn (string $state): string => __('admin.statuses.'.$state))
                    ->badge(),
                SelectColumn::make('status')->label(__('admin.fields.status'))->options($statusOptions)->sortable(),
                TextColumn::make('created_at')->label(__('admin.fields.created_at'))->dateTime()->sortable(),
            ]);
    }
}
