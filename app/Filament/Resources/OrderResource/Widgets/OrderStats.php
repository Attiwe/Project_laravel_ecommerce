<?php

namespace App\Filament\Resources\OrderResource\Widgets;

use App\Models\Order;
use App\Models\Product;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Number;

class OrderStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make(__('admin.widgets.new_orders'), Order::where('status', Order::STATUS_NEW)->count())->color('info'),
            Stat::make(__('admin.widgets.processing'), Order::where('status', Order::STATUS_PROCESSING)->count())->color('warning'),
            Stat::make(__('admin.widgets.shipped'), Order::where('status', Order::STATUS_SHIPPED)->count())->color('primary'),
            Stat::make(__('admin.widgets.delivered'), Order::where('status', Order::STATUS_DELIVERED)->count())->color('success'),
            Stat::make(__('admin.widgets.low_stock_products'), Product::lowStock()->count())->color('danger'),
            Stat::make(__('admin.widgets.average_order'), Number::currency((float) (Order::avg('grand_total') ?? 0), 'EGP')),
        ];
    }
}
