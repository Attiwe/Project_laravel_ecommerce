<?php

namespace App\Services;

use App\Models\InventoryLog;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class InventoryService
{
    /**
     * Decrement stock for a product inside an active DB transaction.
     */
    public function decrementForOrder(Product $product, int $quantity, Order $order, ?User $user = null): InventoryLog
    {
        if ($quantity <= 0) {
            throw new RuntimeException("Invalid quantity {$quantity} for product {$product->name}.");
        }

        $locked = Product::whereKey($product->id)->lockForUpdate()->firstOrFail();

        if ($locked->in_stock < $quantity) {
            throw new RuntimeException("Insufficient stock for {$locked->name}. Available: {$locked->in_stock}.");
        }

        $before = (int) $locked->in_stock;
        $after = $before - $quantity;

        $locked->update(['in_stock' => $after]);

        return InventoryLog::create([
            'product_id' => $locked->id,
            'user_id' => $user?->id ?? $order->user_id,
            'order_id' => $order->id,
            'type' => 'sale',
            'quantity_change' => -$quantity,
            'stock_before' => $before,
            'stock_after' => $after,
            'reason' => "Order #{$order->id}",
        ]);
    }

    /**
     * Adjust stock manually (restock, adjustment, return, cancellation).
     */
    public function adjustStock(
        Product $product,
        int $delta,
        string $type = 'adjustment',
        ?string $reason = null,
        ?User $user = null,
        ?Order $order = null
    ): InventoryLog {
        return DB::transaction(function () use ($product, $delta, $type, $reason, $user, $order) {
            $locked = Product::whereKey($product->id)->lockForUpdate()->firstOrFail();
            $before = (int) $locked->in_stock;
            $after = max(0, $before + $delta);

            $locked->update(['in_stock' => $after]);

            return InventoryLog::create([
                'product_id' => $locked->id,
                'user_id' => $user?->id,
                'order_id' => $order?->id,
                'type' => $type,
                'quantity_change' => $after - $before,
                'stock_before' => $before,
                'stock_after' => $after,
                'reason' => $reason,
            ]);
        });
    }

    /**
     * Restore stock for all items of a canceled order.
     */
    public function restoreForOrder(Order $order, ?User $user = null): void
    {
        $order->loadMissing('items.product');

        foreach ($order->items as $item) {
            if ($item->product) {
                $this->adjustStock(
                    $item->product,
                    (int) $item->quantity,
                    'cancellation',
                    "Restored from canceled Order #{$order->id}",
                    $user,
                    $order
                );
            }
        }
    }
}
