<?php

namespace App\Helpers;

use App\Models\Product;
use Illuminate\Support\Facades\Cookie;

class CartManagement
{
    private const COOKIE_NAME = 'cart_items';
    private const MAX_ITEM_QUANTITY = 99;

    public static function addItemToCart($product_id)
    {
        $items = self::getCartItemsFromCookie();
        $product = Product::query()->whereKey($product_id)->where('is_active', true)->first();

        if (! $product || $product->in_stock < 1) {
            return count($items);
        }

        foreach ($items as $index => $item) {
            if ((int) $item['product_id'] === (int) $product_id) {
                $items[$index]['quantity'] = min((int) $item['quantity'] + 1, (int) $product->in_stock, self::MAX_ITEM_QUANTITY);
                $items[$index]['total_amount'] = round($items[$index]['quantity'] * (float) $product->price, 2);
                self::addCartItemsToCookies($items);

                return count($items);
            }
        }

        $items[] = self::makeCartItem($product, 1);
        self::addCartItemsToCookies($items);

        return count($items);
    }

    public static function addItemToCartWithQty($product_id, $qty = 1)
    {
        $items = self::getCartItemsFromCookie();
        $product = Product::query()->whereKey($product_id)->where('is_active', true)->first();

        if (! $product || $product->in_stock < 1) {
            return count($items);
        }

        $quantity = min(max(1, (int) $qty), (int) $product->in_stock, self::MAX_ITEM_QUANTITY);

        foreach ($items as $index => $item) {
            if ((int) $item['product_id'] === (int) $product_id) {
                $items[$index] = self::makeCartItem($product, $quantity);
                self::addCartItemsToCookies($items);

                return count($items);
            }
        }

        $items[] = self::makeCartItem($product, $quantity);
        self::addCartItemsToCookies($items);

        return count($items);
    }

    private static function makeCartItem(Product $product, int $quantity): array
    {
        $unitAmount = (float) $product->price;

        return [
            'product_id' => $product->id,
            'name' => $product->name,
            'image' => $product->images[0] ?? null,
            'quantity' => $quantity,
            'unit_amount' => $unitAmount,
            'total_amount' => round($unitAmount * $quantity, 2),
        ];
    }

    public static function removeCartItem($product_id)
    {
        $items = array_values(array_filter(
            self::getCartItemsFromCookie(),
            fn (array $item) => (int) $item['product_id'] !== (int) $product_id
        ));

        self::addCartItemsToCookies($items);

        return $items;
    }

    public static function addCartItemsToCookies($cart_items)
    {
        Cookie::queue(self::COOKIE_NAME, json_encode(array_values($cart_items)), 60 * 24 * 30);
    }

    public static function clearCartItems()
    {
        Cookie::queue(Cookie::forget(self::COOKIE_NAME));
    }

    public static function getCartItemsFromCookie(): array
    {
        $storedItems = json_decode(Cookie::get(self::COOKIE_NAME, '[]'), true);

        if (! is_array($storedItems) || $storedItems === []) {
            return [];
        }

        $quantities = [];
        foreach ($storedItems as $item) {
            $productId = filter_var($item['product_id'] ?? null, FILTER_VALIDATE_INT);
            $quantity = filter_var($item['quantity'] ?? null, FILTER_VALIDATE_INT);

            if ($productId && $quantity && $quantity > 0) {
                $quantities[$productId] = min(($quantities[$productId] ?? 0) + $quantity, self::MAX_ITEM_QUANTITY);
            }
        }

        if ($quantities === []) {
            return [];
        }

        $products = Product::query()
            ->whereIn('id', array_keys($quantities))
            ->where('is_active', true)
            ->where('in_stock', '>', 0)
            ->get()
            ->keyBy('id');

        $items = [];
        foreach ($quantities as $productId => $quantity) {
            $product = $products->get($productId);

            if (! $product) {
                continue;
            }

            $items[] = self::makeCartItem($product, min($quantity, (int) $product->in_stock));
        }

        if ($items !== array_values($storedItems)) {
            self::addCartItemsToCookies($items);
        }

        return $items;
    }

    public static function incrementQuentityToCartItem($product_id)
    {
        $items = self::getCartItemsFromCookie();
        $product = Product::query()->whereKey($product_id)->where('is_active', true)->first();

        foreach ($items as $index => $item) {
            if ((int) $item['product_id'] !== (int) $product_id) {
                continue;
            }

            if ($product && $item['quantity'] < $product->in_stock && $item['quantity'] < self::MAX_ITEM_QUANTITY) {
                $items[$index]['quantity']++;
                $items[$index]['unit_amount'] = (float) $product->price;
                $items[$index]['total_amount'] = round($items[$index]['quantity'] * (float) $product->price, 2);
            }

            break;
        }

        self::addCartItemsToCookies($items);

        return $items;
    }

    public static function decrementQuentityToCartItem($product_id)
    {
        $items = self::getCartItemsFromCookie();

        foreach ($items as $index => $item) {
            if ((int) $item['product_id'] !== (int) $product_id) {
                continue;
            }

            if ($item['quantity'] <= 1) {
                unset($items[$index]);
            } else {
                $items[$index]['quantity']--;
                $items[$index]['total_amount'] = round($items[$index]['quantity'] * $items[$index]['unit_amount'], 2);
            }

            break;
        }

        $items = array_values($items);
        self::addCartItemsToCookies($items);

        return $items;
    }

    public static function calculateGrandTotal($items)
    {
        return round(array_sum(array_map(
            fn (array $item) => (float) ($item['total_amount'] ?? 0),
            is_array($items) ? $items : []
        )), 2);
    }
}
