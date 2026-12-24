<?php

namespace App\Filament\Resources\OrderResource\Widgets;

use App\Models\Order;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Number;

class OrderStats extends BaseWidget
{
    protected function getStats(): array
    {
        // Cache the aggregate briefly so repeated dashboard visits avoid a full orders scan.
        $stats = Cache::remember('filament.admin.dashboard.order_stats', now()->addSeconds(30), function (): array {
            $row = Order::query()
                ->selectRaw("SUM(CASE WHEN status = 'new' THEN 1 ELSE 0 END) as new_orders")
                ->selectRaw("SUM(CASE WHEN status = 'processing' THEN 1 ELSE 0 END) as processing_orders")
                ->selectRaw("SUM(CASE WHEN status = 'shipped' THEN 1 ELSE 0 END) as shipped_orders")
                ->selectRaw("SUM(CASE WHEN status = 'canceled' THEN 1 ELSE 0 END) as canceled_orders")
                ->selectRaw("SUM(CASE WHEN status = 'deliverd' THEN 1 ELSE 0 END) as delivered_orders")
                ->selectRaw("COALESCE(AVG(grand_total), 0) as average_order_value")
                ->first();

            return [
                'new_orders' => (int) ($row->new_orders ?? 0),
                'processing_orders' => (int) ($row->processing_orders ?? 0),
                'shipped_orders' => (int) ($row->shipped_orders ?? 0),
                'canceled_orders' => (int) ($row->canceled_orders ?? 0),
                'delivered_orders' => (int) ($row->delivered_orders ?? 0),
                'average_order_value' => (float) ($row->average_order_value ?? 0),
            ];
        });

        return [
            Stat::make('New Orders', $stats['new_orders']),
            Stat::make('Order Processing', $stats['processing_orders']),
            Stat::make('Order Shipped', $stats['shipped_orders']),
            Stat::make('Order Cancelled', $stats['canceled_orders']),
            Stat::make('Order Delivered', $stats['delivered_orders']),
            Stat::make('Average order value', Number::currency($stats['average_order_value'], 'EGP')),
        ];
    }
}
