<?php

namespace App\Models;

/**
 * Product Model
 */
class Product
{

    /**
     * Find product by ID
     * @param int $id
     * @return array|null
     */
    public static function find(int $id): ?array
    {
        return fetchOne("
            SELECT p.*, c.name as category_name 
            FROM products p 
            LEFT JOIN categories c ON p.category_id = c.id 
            WHERE p.id = ?
        ", [$id]);
    }

    /**
     * Find product by slug
     * @param string $slug
     * @return array|null
     */
    public static function findBySlug(string $slug): ?array
    {
        return fetchOne("
            SELECT p.*, c.name as category_name 
            FROM products p 
            LEFT JOIN categories c ON p.category_id = c.id 
            WHERE p.slug = ?
        ", [$slug]);
    }

    /**
     * Get all products with pagination
     * @param int $page
     * @param int $perPage
     * @param array $filters
     * @return array
     */
    public static function paginate(int $page = 1, int $perPage = 12, array $filters = []): array
    {
        $offset = ($page - 1) * $perPage;
        $where = "1=1";
        $params = [];

        // Status filter
        if (isset($filters['status'])) {
            $where .= " AND p.status = ?";
            $params[] = $filters['status'];
        } else {
            $where .= " AND p.status = 'active'";
        }

        // Category filter
        if (!empty($filters['category_id'])) {
            $where .= " AND p.category_id = ?";
            $params[] = $filters['category_id'];
        }

        // Search filter
        if (!empty($filters['search'])) {
            $where .= " AND (p.name LIKE ? OR p.description LIKE ? OR p.sku LIKE ?)";
            $searchTerm = '%' . $filters['search'] . '%';
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }

        // Price range filter
        if (!empty($filters['min_price'])) {
            $where .= " AND p.price >= ?";
            $params[] = $filters['min_price'];
        }
        if (!empty($filters['max_price'])) {
            $where .= " AND p.price <= ?";
            $params[] = $filters['max_price'];
        }

        // Get total count
        $countSql = "SELECT COUNT(*) as total FROM products p WHERE $where";
        $total = fetchOne($countSql, $params)['total'];

        // Sorting
        $orderBy = "p.created_at DESC";
        if (!empty($filters['sort'])) {
            switch ($filters['sort']) {
                case 'price_low':
                    $orderBy = "p.price ASC";
                    break;
                case 'price_high':
                    $orderBy = "p.price DESC";
                    break;
                case 'name':
                    $orderBy = "p.name ASC";
                    break;
                case 'newest':
                    $orderBy = "p.created_at DESC";
                    break;
            }
        }

        // Get products
        $params[] = $perPage;
        $params[] = $offset;
        $sql = "
            SELECT p.*, c.name as category_name,
                   (SELECT image_url FROM product_images WHERE product_id = p.id AND is_primary = TRUE LIMIT 1) as image
            FROM products p 
            LEFT JOIN categories c ON p.category_id = c.id 
            WHERE $where 
            ORDER BY $orderBy 
            LIMIT ? OFFSET ?
        ";

        $products = fetchAll($sql, $params);

        return [
            'data' => $products,
            'total' => (int)$total,
            'per_page' => $perPage,
            'current_page' => $page,
            'last_page' => (int)ceil($total / $perPage)
        ];
    }

    /**
     * Get featured products
     * @param int $limit
     * @return array
     */
    public static function featured(int $limit = 8): array
    {
        return fetchAll("
            SELECT p.*, c.name as category_name,
                   (SELECT image_url FROM product_images WHERE product_id = p.id AND is_primary = TRUE LIMIT 1) as image
            FROM products p 
            LEFT JOIN categories c ON p.category_id = c.id 
            WHERE p.status = 'active' AND p.is_featured = TRUE
            ORDER BY p.created_at DESC 
            LIMIT ?
        ", [$limit]);
    }

    /**
     * Get products by category
     * @param int $categoryId
     * @param int $limit
     * @return array
     */
    public static function byCategory(int $categoryId, int $limit = 12): array
    {
        return fetchAll("
            SELECT p.*, c.name as category_name,
                   (SELECT image_url FROM product_images WHERE product_id = p.id AND is_primary = TRUE LIMIT 1) as image
            FROM products p 
            LEFT JOIN categories c ON p.category_id = c.id 
            WHERE p.category_id = ? AND p.status = 'active'
            ORDER BY p.created_at DESC 
            LIMIT ?
        ", [$categoryId, $limit]);
    }

    /**
     * Create new product
     * @param array $data
     * @return int
     */
    public static function create(array $data): int
    {
        $sql = "INSERT INTO products (name, slug, description, short_description, price, sale_price, cost_price, stock, sku, category_id, status, weight, is_featured) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        query($sql, [
            $data['name'],
            $data['slug'] ?? slug($data['name']),
            $data['description'] ?? null,
            $data['short_description'] ?? null,
            $data['price'],
            $data['sale_price'] ?? null,
            $data['cost_price'] ?? null,
            $data['stock'] ?? 0,
            $data['sku'] ?? null,
            $data['category_id'] ?? null,
            $data['status'] ?? 'draft',
            $data['weight'] ?? null,
            $data['is_featured'] ?? false
        ]);

        return (int)lastInsertId();
    }

    /**
     * Update product
     * @param int $id
     * @param array $data
     * @return bool
     */
    public static function update(int $id, array $data): bool
    {
        $fields = [];
        $params = [];

        $allowedFields = [
            'name',
            'slug',
            'description',
            'short_description',
            'price',
            'sale_price',
            'cost_price',
            'stock',
            'sku',
            'category_id',
            'status',
            'weight',
            'is_featured'
        ];

        foreach ($allowedFields as $field) {
            if (array_key_exists($field, $data)) {
                $fields[] = "$field = ?";
                $params[] = $data[$field];
            }
        }

        if (empty($fields)) {
            return false;
        }

        $params[] = $id;
        $sql = "UPDATE products SET " . implode(', ', $fields) . " WHERE id = ?";

        query($sql, $params);
        return true;
    }

    /**
     * Delete product
     * @param int $id
     * @return bool
     */
    public static function delete(int $id): bool
    {
        // Delete product images first
        query("DELETE FROM product_images WHERE product_id = ?", [$id]);
        query("DELETE FROM products WHERE id = ?", [$id]);
        return true;
    }

    /**
     * Get product images
     * @param int $productId
     * @return array
     */
    public static function getImages(int $productId): array
    {
        return fetchAll(
            "SELECT * FROM product_images WHERE product_id = ? ORDER BY is_primary DESC, sort_order ASC",
            [$productId]
        );
    }

    /**
     * Add product image
     * @param int $productId
     * @param string $imageUrl
     * @param bool $isPrimary
     * @return int
     */
    public static function addImage(int $productId, string $imageUrl, bool $isPrimary = false): int
    {
        // If setting as primary, unset other primaries
        if ($isPrimary) {
            query("UPDATE product_images SET is_primary = FALSE WHERE product_id = ?", [$productId]);
        }

        $sql = "INSERT INTO product_images (product_id, image_url, is_primary) VALUES (?, ?, ?)";
        query($sql, [$productId, $imageUrl, $isPrimary]);

        return (int)lastInsertId();
    }

    /**
     * Delete product image
     * @param int $imageId
     * @return bool
     */
    public static function deleteImage(int $imageId): bool
    {
        query("DELETE FROM product_images WHERE id = ?", [$imageId]);
        return true;
    }

    /**
     * Update stock
     * @param int $productId
     * @param int $quantity (negative to deduct)
     * @return bool
     */
    public static function updateStock(int $productId, int $quantity): bool
    {
        $sql = "UPDATE products SET stock = stock + ? WHERE id = ?";
        query($sql, [$quantity, $productId]);

        // Update status if out of stock
        $product = self::find($productId);
        if ($product && $product['stock'] <= 0) {
            self::update($productId, ['status' => 'out_of_stock']);
        }

        return true;
    }

    /**
     * Count products
     * @param string|null $status
     * @return int
     */
    public static function count(?string $status = null): int
    {
        $sql = "SELECT COUNT(*) as count FROM products";
        $params = [];

        if ($status !== null) {
            $sql .= " WHERE status = ?";
            $params[] = $status;
        }

        return (int)fetchOne($sql, $params)['count'];
    }

    /**
     * Get low stock products
     * @param int $threshold
     * @return array
     */
    public static function lowStock(int $threshold = 10): array
    {
        return fetchAll(
            "SELECT * FROM products WHERE stock <= ? AND stock > 0 AND status = 'active' ORDER BY stock ASC",
            [$threshold]
        );
    }

    /**
     * Search products
     * @param string $query
     * @param int $limit
     * @return array
     */
    public static function search(string $query, int $limit = 10): array
    {
        $searchTerm = '%' . $query . '%';
        return fetchAll("
            SELECT p.id, p.name, p.slug, p.price,
                   (SELECT image_url FROM product_images WHERE product_id = p.id AND is_primary = TRUE LIMIT 1) as image
            FROM products p 
            WHERE p.status = 'active' AND (p.name LIKE ? OR p.sku LIKE ?)
            ORDER BY p.name ASC 
            LIMIT ?
        ", [$searchTerm, $searchTerm, $limit]);
    }
}
