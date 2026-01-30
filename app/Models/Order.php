<?php

namespace App\Models;

/**
 * Order Model
 */
class Order
{

    /**
     * Find order by ID
     * @param int $id
     * @return array|null
     */
    public static function find(int $id): ?array
    {
        return fetchOne("
            SELECT o.*, u.name as customer_name, u.email as customer_email
            FROM orders o
            LEFT JOIN users u ON o.user_id = u.id
            WHERE o.id = ?
        ", [$id]);
    }

    /**
     * Find order by order number
     * @param string $orderNumber
     * @return array|null
     */
    public static function findByOrderNumber(string $orderNumber): ?array
    {
        return fetchOne("
            SELECT o.*, u.name as customer_name, u.email as customer_email
            FROM orders o
            LEFT JOIN users u ON o.user_id = u.id
            WHERE o.order_number = ?
        ", [$orderNumber]);
    }

    /**
     * Get user orders
     * @param int $userId
     * @param int $page
     * @param int $perPage
     * @return array
     */
    public static function userOrders(int $userId, int $page = 1, int $perPage = 10): array
    {
        $offset = ($page - 1) * $perPage;

        $total = fetchOne("SELECT COUNT(*) as total FROM orders WHERE user_id = ?", [$userId])['total'];

        $orders = fetchAll("
            SELECT * FROM orders 
            WHERE user_id = ? 
            ORDER BY created_at DESC 
            LIMIT ? OFFSET ?
        ", [$userId, $perPage, $offset]);

        return [
            'data' => $orders,
            'total' => (int)$total,
            'current_page' => $page,
            'last_page' => (int)ceil($total / $perPage)
        ];
    }

    /**
     * Get all orders with pagination (admin)
     * @param int $page
     * @param int $perPage
     * @param array $filters
     * @return array
     */
    public static function paginate(int $page = 1, int $perPage = 20, array $filters = []): array
    {
        $offset = ($page - 1) * $perPage;
        $where = "1=1";
        $params = [];

        if (!empty($filters['status'])) {
            $where .= " AND o.status = ?";
            $params[] = $filters['status'];
        }

        if (!empty($filters['search'])) {
            $where .= " AND (o.order_number LIKE ? OR u.name LIKE ? OR u.email LIKE ?)";
            $searchTerm = '%' . $filters['search'] . '%';
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }

        $countSql = "SELECT COUNT(*) as total FROM orders o LEFT JOIN users u ON o.user_id = u.id WHERE $where";
        $total = fetchOne($countSql, $params)['total'];

        $params[] = $perPage;
        $params[] = $offset;
        $sql = "
            SELECT o.*, u.name as customer_name, u.email as customer_email
            FROM orders o
            LEFT JOIN users u ON o.user_id = u.id
            WHERE $where
            ORDER BY o.created_at DESC
            LIMIT ? OFFSET ?
        ";

        $orders = fetchAll($sql, $params);

        return [
            'data' => $orders,
            'total' => (int)$total,
            'current_page' => $page,
            'last_page' => (int)ceil($total / $perPage)
        ];
    }

    /**
     * Create order from cart
     * @param int $cartId
     * @param array $data
     * @return int
     */
    public static function createFromCart(int $cartId, array $data): int
    {
        // Get cart summary
        $cartSummary = Cart::getSummary($cartId);

        if (empty($cartSummary['items'])) {
            throw new \Exception('Cart is empty');
        }

        // Generate order number
        $orderNumber = 'ORD-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));

        // Calculate totals
        $subtotal = $cartSummary['subtotal'];
        $shippingFee = $data['shipping_fee'] ?? 0;
        $discount = $data['discount'] ?? 0;
        $totalAmount = $subtotal + $shippingFee - $discount;

        // Create order
        $sql = "INSERT INTO orders (user_id, order_number, subtotal, shipping_fee, discount, total_amount, 
                status, shipping_name, shipping_phone, shipping_address, shipping_city, shipping_state, 
                shipping_postcode, notes) 
                VALUES (?, ?, ?, ?, ?, ?, 'pending', ?, ?, ?, ?, ?, ?, ?)";

        query($sql, [
            $data['user_id'] ?? null,
            $orderNumber,
            $subtotal,
            $shippingFee,
            $discount,
            $totalAmount,
            $data['shipping_name'],
            $data['shipping_phone'],
            $data['shipping_address'],
            $data['shipping_city'],
            $data['shipping_state'],
            $data['shipping_postcode'],
            $data['notes'] ?? null
        ]);

        $orderId = (int)lastInsertId();

        // Create order items
        foreach ($cartSummary['items'] as $item) {
            $price = $item['sale_price'] ?? $item['current_price'];
            $sql = "INSERT INTO order_items (order_id, product_id, product_name, product_sku, 
                    unit_price, quantity, total) 
                    VALUES (?, ?, ?, ?, ?, ?, ?)";

            query($sql, [
                $orderId,
                $item['product_id'],
                $item['name'],
                $item['sku'] ?? null,
                $price,
                $item['quantity'],
                $price * $item['quantity']
            ]);

            // Deduct stock
            Product::updateStock($item['product_id'], -$item['quantity']);
        }

        // Clear cart
        Cart::clear($cartId);

        return $orderId;
    }

    /**
     * Get order items
     * @param int $orderId
     * @return array
     */
    public static function getItems(int $orderId): array
    {
        return fetchAll("
            SELECT oi.*, 
                   (SELECT image_url FROM product_images WHERE product_id = oi.product_id AND is_primary = TRUE LIMIT 1) as image
            FROM order_items oi
            WHERE oi.order_id = ?
        ", [$orderId]);
    }

    /**
     * Update order status
     * @param int $orderId
     * @param string $status
     * @return bool
     */
    public static function updateStatus(int $orderId, string $status): bool
    {
        $validStatuses = ['pending', 'paid', 'processing', 'shipped', 'completed', 'cancelled'];
        if (!in_array($status, $validStatuses)) {
            return false;
        }

        query("UPDATE orders SET status = ? WHERE id = ?", [$status, $orderId]);
        return true;
    }

    /**
     * Count orders
     * @param string|null $status
     * @return int
     */
    public static function count(?string $status = null): int
    {
        $sql = "SELECT COUNT(*) as count FROM orders";
        $params = [];

        if ($status) {
            $sql .= " WHERE status = ?";
            $params[] = $status;
        }

        return (int)fetchOne($sql, $params)['count'];
    }

    /**
     * Get total sales
     * @param string|null $period (today, week, month, year)
     * @return float
     */
    public static function totalSales(?string $period = null): float
    {
        $sql = "SELECT COALESCE(SUM(total_amount), 0) as total FROM orders WHERE status IN ('paid', 'processing', 'shipped', 'completed')";
        $params = [];

        if ($period) {
            switch ($period) {
                case 'today':
                    $sql .= " AND DATE(created_at) = CURDATE()";
                    break;
                case 'week':
                    $sql .= " AND created_at >= DATE_SUB(NOW(), INTERVAL 1 WEEK)";
                    break;
                case 'month':
                    $sql .= " AND created_at >= DATE_SUB(NOW(), INTERVAL 1 MONTH)";
                    break;
                case 'year':
                    $sql .= " AND created_at >= DATE_SUB(NOW(), INTERVAL 1 YEAR)";
                    break;
            }
        }

        return (float)fetchOne($sql, $params)['total'];
    }

    /**
     * Get recent orders
     * @param int $limit
     * @return array
     */
    public static function recent(int $limit = 5): array
    {
        return fetchAll("
            SELECT o.*, u.name as customer_name
            FROM orders o
            LEFT JOIN users u ON o.user_id = u.id
            ORDER BY o.created_at DESC
            LIMIT ?
        ", [$limit]);
    }
}
