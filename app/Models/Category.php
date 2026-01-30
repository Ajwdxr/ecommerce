<?php

namespace App\Models;

/**
 * Category Model
 */
class Category
{

    /**
     * Find category by ID
     * @param int $id
     * @return array|null
     */
    public static function find(int $id): ?array
    {
        return fetchOne("SELECT * FROM categories WHERE id = ?", [$id]);
    }

    /**
     * Find category by slug
     * @param string $slug
     * @return array|null
     */
    public static function findBySlug(string $slug): ?array
    {
        return fetchOne("SELECT * FROM categories WHERE slug = ?", [$slug]);
    }

    /**
     * Get all categories
     * @param bool $activeOnly
     * @return array
     */
    public static function all(bool $activeOnly = true): array
    {
        $sql = "SELECT * FROM categories";
        if ($activeOnly) {
            $sql .= " WHERE is_active = TRUE";
        }
        $sql .= " ORDER BY sort_order ASC, name ASC";
        return fetchAll($sql);
    }

    /**
     * Get categories with product count
     * @return array
     */
    public static function withProductCount(): array
    {
        return fetchAll("
            SELECT c.*, COUNT(p.id) as product_count 
            FROM categories c 
            LEFT JOIN products p ON c.id = p.category_id AND p.status = 'active'
            WHERE c.is_active = TRUE
            GROUP BY c.id 
            ORDER BY c.sort_order ASC, c.name ASC
        ");
    }

    /**
     * Get categories for dropdown
     * @return array
     */
    public static function dropdown(): array
    {
        return fetchAll("SELECT id, name FROM categories WHERE is_active = TRUE ORDER BY name ASC");
    }

    /**
     * Create new category
     * @param array $data
     * @return int
     */
    public static function create(array $data): int
    {
        $sql = "INSERT INTO categories (name, slug, description, image, parent_id, is_active, sort_order) 
                VALUES (?, ?, ?, ?, ?, ?, ?)";

        query($sql, [
            $data['name'],
            $data['slug'] ?? slug($data['name']),
            $data['description'] ?? null,
            $data['image'] ?? null,
            $data['parent_id'] ?? null,
            $data['is_active'] ?? true,
            $data['sort_order'] ?? 0
        ]);

        return (int)lastInsertId();
    }

    /**
     * Update category
     * @param int $id
     * @param array $data
     * @return bool
     */
    public static function update(int $id, array $data): bool
    {
        $fields = [];
        $params = [];

        $allowedFields = ['name', 'slug', 'description', 'image', 'parent_id', 'is_active', 'sort_order'];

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
        $sql = "UPDATE categories SET " . implode(', ', $fields) . " WHERE id = ?";

        query($sql, $params);
        return true;
    }

    /**
     * Delete category
     * @param int $id
     * @return bool
     */
    public static function delete(int $id): bool
    {
        // Check if category has products
        $count = fetchOne("SELECT COUNT(*) as count FROM products WHERE category_id = ?", [$id])['count'];
        if ($count > 0) {
            return false; // Cannot delete category with products
        }

        query("DELETE FROM categories WHERE id = ?", [$id]);
        return true;
    }

    /**
     * Count all categories
     * @return int
     */
    public static function count(): int
    {
        return (int)fetchOne("SELECT COUNT(*) as count FROM categories")['count'];
    }
}
