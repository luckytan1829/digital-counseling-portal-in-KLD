<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

/**
 * ConcernCategory Model — manages dynamic primary concern categories (Academic & Social/Personal)
 * and individual database-driven concerns.
 */
class ConcernCategory
{
    private Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * Retrieve the two main categories (Academic, Social/Personal) with all their concerns.
     */
    public function getAll(): array
    {
        $categories = $this->db->fetchAll(
            "SELECT c.id, c.name, c.is_active, c.created_at, c.updated_at,
                    COUNT(cn.id) AS total_subcategories,
                    SUM(CASE WHEN cn.is_active = 1 THEN 1 ELSE 0 END) AS active_subcategories
             FROM concern_categories c
             LEFT JOIN concerns cn ON cn.category_id = c.id
             WHERE c.name IN ('Academic', 'Social/Personal')
             GROUP BY c.id, c.name, c.is_active, c.created_at, c.updated_at
             ORDER BY c.id ASC"
        );

        $concerns = $this->db->fetchAll(
            "SELECT cn.id, cn.category_id, cn.concern_name, cn.concern_name AS name,
                    cn.is_active, cn.created_at, cn.updated_at
             FROM concerns cn
             JOIN concern_categories c ON c.id = cn.category_id
             WHERE c.name IN ('Academic', 'Social/Personal')
             ORDER BY cn.id ASC"
        );

        // Group concerns by category_id
        $concernMap = [];
        foreach ($concerns as $con) {
            $catId = (int)$con['category_id'];
            if (!isset($concernMap[$catId])) {
                $concernMap[$catId] = [];
            }
            $concernMap[$catId][] = $con;
        }

        foreach ($categories as &$cat) {
            $catId = (int)$cat['id'];
            $items = $concernMap[$catId] ?? [];
            $cat['concerns'] = $items;
            $cat['subcategories'] = $items; // alias for backwards compatibility
            $cat['total_subcategories'] = count($items);
            $cat['active_subcategories'] = count(array_filter($items, fn($i) => (int)$i['is_active'] === 1));
        }
        unset($cat);

        return $categories;
    }

    /**
     * Retrieve active categories and their active concerns for student request form.
     */
    public function getActiveTree(): array
    {
        $categories = $this->db->fetchAll(
            "SELECT id, name
             FROM concern_categories
             WHERE is_active = 1 AND name IN ('Academic', 'Social/Personal')
             ORDER BY id ASC"
        );

        if (empty($categories)) {
            return [];
        }

        $concerns = $this->db->fetchAll(
            "SELECT cn.id, cn.category_id, cn.concern_name, cn.concern_name AS name
             FROM concerns cn
             JOIN concern_categories c ON c.id = cn.category_id
             WHERE cn.is_active = 1 AND c.is_active = 1 AND c.name IN ('Academic', 'Social/Personal')
             ORDER BY cn.id ASC"
        );

        $concernMap = [];
        foreach ($concerns as $con) {
            $catId = (int)$con['category_id'];
            if (!isset($concernMap[$catId])) {
                $concernMap[$catId] = [];
            }
            $concernMap[$catId][] = $con;
        }

        $result = [];
        foreach ($categories as $cat) {
            $catId = (int)$cat['id'];
            $subs = $concernMap[$catId] ?? [];
            if (!empty($subs)) {
                $cat['concerns'] = $subs;
                $cat['subcategories'] = $subs; // backwards compatible
                $result[] = $cat;
            }
        }

        return $result;
    }

    /**
     * Find single category by ID.
     */
    public function findById(int $id): ?array
    {
        return $this->db->fetchOne(
            "SELECT * FROM concern_categories WHERE id = ?",
            [$id]
        );
    }

    /**
     * Find single concern by ID.
     */
    public function findConcernById(int $id): ?array
    {
        $row = $this->db->fetchOne(
            "SELECT cn.*, cn.concern_name AS name, c.name AS category_name
             FROM concerns cn
             JOIN concern_categories c ON c.id = cn.category_id
             WHERE cn.id = ?",
            [$id]
        );
        return $row;
    }

    /**
     * Alias for legacy calls: findSubcategoryById
     */
    public function findSubcategoryById(int $id): ?array
    {
        return $this->findConcernById($id);
    }

    /**
     * Check if a concern name already exists under a category (case-insensitive).
     */
    public function concernExists(int $categoryId, string $concernName, ?int $excludeId = null): bool
    {
        $sql = "SELECT id FROM concerns WHERE category_id = ? AND LOWER(TRIM(concern_name)) = LOWER(TRIM(?))";
        $params = [$categoryId, $concernName];
        if ($excludeId !== null) {
            $sql .= " AND id != ?";
            $params[] = $excludeId;
        }
        $row = $this->db->fetchOne($sql, $params);
        return $row !== null;
    }

    /**
     * Alias for legacy calls: subcategoryExists
     */
    public function subcategoryExists(int $categoryId, string $name, ?int $excludeId = null): bool
    {
        return $this->concernExists($categoryId, $name, $excludeId);
    }

    /**
     * Add a new concern under Academic or Social/Personal category.
     */
    public function createConcern(int $categoryId, string $concernName, ?int $userId = null): int
    {
        $this->db->query(
            "INSERT INTO concerns (category_id, concern_name, is_active, created_at, updated_at)
             VALUES (?, ?, 1, NOW(), NOW())",
            [$categoryId, $concernName]
        );
        $id = (int) $this->db->lastInsertId();

        // Also sync to concern_subcategories for legacy compatibility
        try {
            $this->db->query(
                "INSERT INTO concern_subcategories (id, category_id, name, is_active, created_at, updated_at)
                 VALUES (?, ?, ?, 1, NOW(), NOW())
                 ON DUPLICATE KEY UPDATE name = VALUES(name), is_active = VALUES(is_active), updated_at = NOW()",
                [$id, $categoryId, $concernName]
            );
        } catch (\Throwable $e) {}

        return $id;
    }

    /**
     * Alias for legacy calls: createSubcategory
     */
    public function createSubcategory(int $categoryId, string $name, ?int $userId = null): int
    {
        return $this->createConcern($categoryId, $name, $userId);
    }

    /**
     * Update an existing concern.
     */
    public function updateConcern(int $id, int $categoryId, string $concernName, ?int $userId = null): void
    {
        $this->db->query(
            "UPDATE concerns SET category_id = ?, concern_name = ?, updated_at = NOW() WHERE id = ?",
            [$categoryId, $concernName, $id]
        );

        // Also sync to concern_subcategories
        try {
            $this->db->query(
                "UPDATE concern_subcategories SET category_id = ?, name = ?, updated_at = NOW() WHERE id = ?",
                [$categoryId, $concernName, $id]
            );
        } catch (\Throwable $e) {}
    }

    /**
     * Alias for legacy calls: updateSubcategory
     */
    public function updateSubcategory(int $id, int $categoryId, string $name, ?int $userId = null): void
    {
        $this->updateConcern($id, $categoryId, $name, $userId);
    }

    /**
     * Activate or deactivate a concern (no hard delete to preserve historical records).
     */
    public function setConcernStatus(int $id, bool $isActive, ?int $userId = null): void
    {
        $this->db->query(
            "UPDATE concerns SET is_active = ?, updated_at = NOW() WHERE id = ?",
            [$isActive ? 1 : 0, $id]
        );

        // Also sync to concern_subcategories
        try {
            $this->db->query(
                "UPDATE concern_subcategories SET is_active = ?, updated_at = NOW() WHERE id = ?",
                [$isActive ? 1 : 0, $id]
            );
        } catch (\Throwable $e) {}
    }

    /**
     * Alias for legacy calls: setSubcategoryStatus
     */
    public function setSubcategoryStatus(int $id, bool $isActive, ?int $userId = null): void
    {
        $this->setConcernStatus($id, $isActive, $userId);
    }

    /**
     * Block adding new main categories as required by policy.
     */
    public function createCategory(string $name, ?int $userId = null): int
    {
        throw new \Exception('Creating additional main categories is not permitted. Only Academic and Social/Personal are allowed.');
    }

    /**
     * Update category name (if ever needed for Academic or Social/Personal).
     */
    public function updateCategory(int $id, string $name, ?int $userId = null): void
    {
        if (!in_array($name, ['Academic', 'Social/Personal'], true)) {
            throw new \Exception('Only Academic and Social/Personal category names are permitted.');
        }
        $this->db->query(
            "UPDATE concern_categories SET name = ?, updated_at = NOW() WHERE id = ?",
            [$name, $id]
        );
    }

    /**
     * Category status toggle.
     */
    public function setCategoryStatus(int $id, bool $isActive, ?int $userId = null): void
    {
        $this->db->query(
            "UPDATE concern_categories SET is_active = ?, updated_at = NOW() WHERE id = ?",
            [$isActive ? 1 : 0, $id]
        );
    }
}
