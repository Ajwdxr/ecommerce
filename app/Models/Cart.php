<?php

namespace App\Models;

/**
 * Cart Model
 */
class Cart
{

    /**
     * Get or create cart for user/session
     * @param int|null $userId
     * @param string|null $sessionId
     * @return array
     */
    public static function getOrCreate(?int $userId = null, ?string $sessionId = null): array
    {
        if ($userId) {
            $cart = fetchOne("SELECT * FROM carts WHERE user_id = ?", [$userId]);
        } else {
            $cart = fetchOne("SELECT * FROM carts WHERE session_id = ?", [$sessionId]);
        }

        if (!$cart) {
            $sql = "INSERT INTO carts (user_id, session_id) VALUES (?, ?)";
            query($sql, [$userId, $sessionId]);
            $cart = [
                'id' => (int)lastInsertId(),
                'user_id' => $userId,
                'session_id' => $sessionId
            ];
        }

        return $cart;
    }

    /**
     * Get cart items with product details
     * @param int $cartId
     * @return array
     */
    public static function getItems(int $cartId): array
    {
        return fetchAll("
            SELECT ci.*, p.name, p.slug, p.price as current_price, p.sale_price, p.stock,
                   (SELECT image_url FROM product_images WHERE product_id = p.id AND is_primary = TRUE LIMIT 1) as image
            FROM cart_items ci
            JOIN products p ON ci.product_id = p.id
            WHERE ci.cart_id = ?
            ORDER BY ci.created_at DESC
        ", [$cartId]);
    }

    /**
     * Get cart summary
     * @param int $cartId
     * @return array
     */
    public static function getSummary(int $cartId): array
    {
        $items = self::getItems($cartId);
        $subtotal = 0;
        $totalItems = 0;

        foreach ($items as $item) {
            $price = $item['sale_price'] ?? $item['current_price'];
            $subtotal += $price * $item['quantity'];
            $totalItems += $item['quantity'];
        }

        return [
            'items' => $items,
            'item_count' => count($items),
            'total_quantity' => $totalItems,
            'subtotal' => $subtotal
        ];
    }

    /**
     * Add item to cart
     * @param int $cartId
     * @param int $productId
     * @param int $quantity
     * @return bool
     */
    public static function addItem(int $cartId, int $productId, int $quantity = 1): bool
    {
        // Check if product exists and is active
        $product = fetchOne("SELECT id, price, sale_price, stock FROM products WHERE id = ? AND status = 'active'", [$productId]);
        if (!$product) {
            return false;
        }

        // Check stock
        if ($product['stock'] < $quantity) {
            return false;
        }

        $price = $product['sale_price'] ?? $product['price'];

        // Check if item already in cart
        $existing = fetchOne("SELECT * FROM cart_items WHERE cart_id = ? AND product_id = ?", [$cartId, $productId]);

        if ($existing) {
            // Update quantity
            $newQty = $existing['quantity'] + $quantity;
            if ($newQty > $product['stock']) {
                $newQty = $product['stock'];
            }
            query("UPDATE cart_items SET quantity = ?, unit_price = ? WHERE id = ?", [$newQty, $price, $existing['id']]);
        } else {
            // Insert new item
            query(
                "INSERT INTO cart_items (cart_id, product_id, quantity, unit_price) VALUES (?, ?, ?, ?)",
                [$cartId, $productId, $quantity, $price]
            );
        }

        return true;
    }

    /**
     * Update item quantity
     * @param int $cartId
     * @param int $productId
     * @param int $quantity
     * @return bool
     */
    public static function updateItem(int $cartId, int $productId, int $quantity): bool
    {
        if ($quantity <= 0) {
            return self::removeItem($cartId, $productId);
        }

        // Check stock
        $product = fetchOne("SELECT stock FROM products WHERE id = ?", [$productId]);
        if (!$product || $quantity > $product['stock']) {
            return false;
        }

        query(
            "UPDATE cart_items SET quantity = ? WHERE cart_id = ? AND product_id = ?",
            [$quantity, $cartId, $productId]
        );
        return true;
    }

    /**
     * Remove item from cart
     * @param int $cartId
     * @param int $productId
     * @return bool
     */
    public static function removeItem(int $cartId, int $productId): bool
    {
        query("DELETE FROM cart_items WHERE cart_id = ? AND product_id = ?", [$cartId, $productId]);
        return true;
    }

    /**
     * Clear cart
     * @param int $cartId
     * @return bool
     */
    public static function clear(int $cartId): bool
    {
        query("DELETE FROM cart_items WHERE cart_id = ?", [$cartId]);
        return true;
    }

    /**
     * Get item count for cart
     * @param int $cartId
     * @return int
     */
    public static function itemCount(int $cartId): int
    {
        $result = fetchOne("SELECT COALESCE(SUM(quantity), 0) as count FROM cart_items WHERE cart_id = ?", [$cartId]);
        return (int)($result['count'] ?? 0);
    }

    /**
     * Merge guest cart into user cart
     * @param string $sessionId
     * @param int $userId
     * @return void
     */
    public static function merge(string $sessionId, int $userId): void
    {
        $guestCart = fetchOne("SELECT * FROM carts WHERE session_id = ? AND user_id IS NULL", [$sessionId]);
        if (!$guestCart) {
            return;
        }

        $userCart = self::getOrCreate($userId, null);

        // Move items from guest cart to user cart
        $guestItems = self::getItems($guestCart['id']);
        foreach ($guestItems as $item) {
            self::addItem($userCart['id'], $item['product_id'], $item['quantity']);
        }

        // Delete guest cart
        query("DELETE FROM cart_items WHERE cart_id = ?", [$guestCart['id']]);
        query("DELETE FROM carts WHERE id = ?", [$guestCart['id']]);
    }
}
