<?php

namespace App\Helpers;

use App\Models\Product;
use Illuminate\Support\Facades\Cookie;

class CartManagement
{
    public const COOKIE_NAME = 'cart_items';

    public static function addItemToCart(int $product_id): int
    {
        $cart_items = self::getCartItemsFromCookie();
        $product = Product::active()->find($product_id);

        if (! $product || $product->in_stock <= 0) {
            return count($cart_items);
        }

        $unit_amount = $product->effective_price;
        $existing_item = self::findItemIndex($cart_items, $product_id);

        if ($existing_item !== null) {
            $new_qty = min($cart_items[$existing_item]['quantity'] + 1, (int) $product->in_stock);
            $cart_items[$existing_item]['quantity'] = $new_qty;
            $cart_items[$existing_item]['unit_amount'] = $unit_amount;
            $cart_items[$existing_item]['total_amount'] = round($new_qty * $unit_amount, 2);
        } else {
            $cart_items[] = [
                'product_id' => $product->id,
                'name' => $product->name,
                'slug' => $product->slug,
                'image' => $product->primary_image,
                'quantity' => 1,
                'unit_amount' => $unit_amount,
                'total_amount' => $unit_amount,
            ];
        }

        self::addCartItemsToCookies($cart_items);

        return count($cart_items);
    }

    public static function addItemToCartWithQty(int $product_id, int $qty = 1): int
    {
        $cart_items = self::getCartItemsFromCookie();
        $product = Product::active()->find($product_id);

        if (! $product || $product->in_stock <= 0) {
            return count($cart_items);
        }

        $qty = max(1, min($qty, (int) $product->in_stock));
        $unit_amount = $product->effective_price;
        $existing_item = self::findItemIndex($cart_items, $product_id);

        if ($existing_item !== null) {
            $cart_items[$existing_item]['quantity'] = $qty;
            $cart_items[$existing_item]['unit_amount'] = $unit_amount;
            $cart_items[$existing_item]['total_amount'] = round($qty * $unit_amount, 2);
        } else {
            $cart_items[] = [
                'product_id' => $product->id,
                'name' => $product->name,
                'slug' => $product->slug,
                'image' => $product->primary_image,
                'quantity' => $qty,
                'unit_amount' => $unit_amount,
                'total_amount' => round($qty * $unit_amount, 2),
            ];
        }

        self::addCartItemsToCookies($cart_items);

        return count($cart_items);
    }

    /**
     * Add multiple products (e.g. Build Your Own Basket or Bundles) to cart at once.
     *
     * @param  array<int, int>  $productQuantities  [product_id => quantity]
     */
    public static function addMultipleItemsToCart(array $productQuantities): int
    {
        $cart_items = self::getCartItemsFromCookie();

        foreach ($productQuantities as $product_id => $qty) {
            $product_id = (int) $product_id;
            $qty = max(1, (int) $qty);
            $product = Product::active()->find($product_id);

            if (! $product || $product->in_stock <= 0) {
                continue;
            }

            $unit_amount = $product->effective_price;
            $existing_item = self::findItemIndex($cart_items, $product_id);

            if ($existing_item !== null) {
                $new_qty = min($cart_items[$existing_item]['quantity'] + $qty, (int) $product->in_stock);
                $cart_items[$existing_item]['quantity'] = $new_qty;
                $cart_items[$existing_item]['unit_amount'] = $unit_amount;
                $cart_items[$existing_item]['total_amount'] = round($new_qty * $unit_amount, 2);
            } else {
                $clamped = min($qty, (int) $product->in_stock);
                $cart_items[] = [
                    'product_id' => $product->id,
                    'name' => $product->name,
                    'slug' => $product->slug,
                    'image' => $product->primary_image,
                    'quantity' => $clamped,
                    'unit_amount' => $unit_amount,
                    'total_amount' => round($clamped * $unit_amount, 2),
                ];
            }
        }

        self::addCartItemsToCookies($cart_items);

        return count($cart_items);
    }

    public static function removeCartItem(int $product_id): array
    {
        $cart_items = self::getCartItemsFromCookie();
        $index = self::findItemIndex($cart_items, $product_id);

        if ($index !== null) {
            unset($cart_items[$index]);
            $cart_items = array_values($cart_items);
        }

        self::addCartItemsToCookies($cart_items);

        return $cart_items;
    }

    public static function addCartItemsToCookies(array $cart_items): void
    {
        Cookie::queue(self::COOKIE_NAME, json_encode(array_values($cart_items)), 60 * 24 * 30);
    }

    public static function clearCartItems(): void
    {
        Cookie::queue(Cookie::forget(self::COOKIE_NAME));
    }

    public static function getCartItemsFromCookie(): array
    {
        $raw = Cookie::get(self::COOKIE_NAME);
        if (! $raw) {
            return [];
        }

        $cart_items = json_decode($raw, true);

        return is_array($cart_items) ? array_values($cart_items) : [];
    }

    public static function incrementQuentityToCartItem(int $product_id): array
    {
        $cart_items = self::getCartItemsFromCookie();
        $index = self::findItemIndex($cart_items, $product_id);

        if ($index !== null) {
            $product = Product::find($product_id);
            $max_stock = $product ? (int) $product->in_stock : $cart_items[$index]['quantity'];
            $unit_amount = $product ? $product->effective_price : (float) $cart_items[$index]['unit_amount'];

            $new_qty = min($cart_items[$index]['quantity'] + 1, max(1, $max_stock));
            $cart_items[$index]['quantity'] = $new_qty;
            $cart_items[$index]['unit_amount'] = $unit_amount;
            $cart_items[$index]['total_amount'] = round($new_qty * $unit_amount, 2);
        }

        self::addCartItemsToCookies($cart_items);

        return $cart_items;
    }

    public static function decrementQuentityToCartItem(int $product_id): array
    {
        $cart_items = self::getCartItemsFromCookie();
        $index = self::findItemIndex($cart_items, $product_id);

        if ($index !== null) {
            if ($cart_items[$index]['quantity'] > 1) {
                $cart_items[$index]['quantity']--;
                $cart_items[$index]['total_amount'] = round(
                    $cart_items[$index]['quantity'] * (float) $cart_items[$index]['unit_amount'],
                    2
                );
            } else {
                unset($cart_items[$index]);
                $cart_items = array_values($cart_items);
            }
        }

        self::addCartItemsToCookies($cart_items);

        return $cart_items;
    }

    public static function calculateGrandTotal(array $items): float
    {
        return round((float) array_sum(array_column($items, 'total_amount')), 2);
    }

    protected static function findItemIndex(array $cart_items, int $product_id): ?int
    {
        foreach ($cart_items as $key => $item) {
            if ((int) ($item['product_id'] ?? 0) === $product_id) {
                return $key;
            }
        }

        return null;
    }
}
