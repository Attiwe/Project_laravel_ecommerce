<?php

namespace App\Helpers;

use App\Models\Product;
use Illuminate\Support\Collection;

class CompareManagement
{
    public const SESSION_KEY = 'compare_products';

    public const MAX_ITEMS = 4;

    /**
     * @return array<int, int>
     */
    public static function getIds(): array
    {
        $ids = session(self::SESSION_KEY, []);

        return is_array($ids) ? array_values(array_map('intval', $ids)) : [];
    }

    public static function toggle(int $productId): array
    {
        $ids = self::getIds();

        if (in_array($productId, $ids, true)) {
            $ids = array_values(array_filter($ids, fn (int $id) => $id !== $productId));
            $status = 'removed';
        } elseif (count($ids) >= self::MAX_ITEMS) {
            return ['ids' => $ids, 'status' => 'full'];
        } else {
            $ids[] = $productId;
            $status = 'added';
        }

        session([self::SESSION_KEY => $ids]);

        return ['ids' => $ids, 'status' => $status];
    }

    public static function remove(int $productId): array
    {
        $ids = array_values(array_filter(self::getIds(), fn (int $id) => $id !== $productId));
        session([self::SESSION_KEY => $ids]);

        return $ids;
    }

    public static function clear(): void
    {
        session()->forget(self::SESSION_KEY);
    }

    public static function getProducts(): Collection
    {
        $ids = self::getIds();
        if (empty($ids)) {
            return collect();
        }

        return Product::active()
            ->whereIn('id', $ids)
            ->with(['brand', 'category', 'concerns'])
            ->withAvg('approvedReviews', 'rating')
            ->withCount('approvedReviews')
            ->get();
    }
}
