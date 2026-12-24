<?php

namespace App\Filament\Resources\OrderResource\Widgets;

use App\Models\Order;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Number;

class OrderStats extends BaseWidget
{
    protected function getStats(): array
    {
        // Fetch every dashboard metric in one aggregate query instead of six queries.
        $stats = Order::query()
            ->selectRaw("COUNT(*) as total_orders")
            ->selectRaw("SUM(CASE WHEN status = 'new' THEN 1 ELSE 0 END) as new_orders")
            ->selectRaw("SUM(CASE WHEN status = 'processing' THEN 1 ELSE 0 END) as processing_orders")
            ->selectRaw("SUM(CASE WHEN status = 'shipped' THEN 1 ELSE 0 END) as shipped_orders")
            ->selectRaw("SUM(CASE WHEN status = 'canceled' THEN 1 ELSE 0 END) as canceled_orders")
            ->selectRaw("SUM(CASE WHEN status = 'deliverd' THEN 1 ELSE 0 END) as delivered_orders")
            ->selectRaw("COALESCE(AVG(grand_total), 0) as average_order_value")
            ->first();

        return [
            Stat::make('New Orders', (int) $stats->new_orders),
            Stat::make('Order Processing', (int) $stats->processing_orders),
            Stat::make('Order Shipped', (int) $stats->shipped_orders),
            Stat::make('Order Cancelled', (int) $stats->canceled_orders),
            Stat::make('Order Delivered', (int) $stats->delivered_orders),
            Stat::make('Average order value', Number::currency((float) $stats->average_order_value, 'EGP')),
        ];
    }
}
