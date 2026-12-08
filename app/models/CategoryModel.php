<?php

namespace app\models;

class CategoryModel
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function allActive(): array
    {
        return $this->db->query(
            'SELECT id, name FROM categories WHERE deleted_at IS NULL ORDER BY name ASC'
        )->fetchAll();
    }

    public function allWithCounts(bool $trash = false): array
    {
        $condition = $trash ? 'c.deleted_at IS NOT NULL' : 'c.deleted_at IS NULL';
        return $this->db->query(
            "SELECT c.*,
                    (SELECT COUNT(*) FROM products p
                     WHERE p.category_id = c.id AND p.deleted_at IS NULL) AS product_count
             FROM categories c
             WHERE " . $condition . "
             ORDER BY c.name ASC"
        )->fetchAll();
    }

    public function getById(int $id, bool $withDeleted = false): ?array
    {
        $sql = 'SELECT * FROM categories WHERE id = ?';
        if (!$withDeleted) {
            $sql .= ' AND deleted_at IS NULL';
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        $category = $stmt->fetch();
        return $category ?: null;
    }

    public function nameExists(string $name, ?int $exceptId = null): bool
    {
        if ($exceptId !== null) {
            $stmt = $this->db->prepare('SELECT COUNT(*) FROM categories WHERE name = ? AND id <> ?');
            $stmt->execute([$name, $exceptId]);
        } else {
            $stmt = $this->db->prepare('SELECT COUNT(*) FROM categories WHERE name = ?');
            $stmt->execute([$name]);
        }
        return (int) $stmt->fetchColumn() > 0;
    }

    public function create(string $name): int
    {
        $stmt = $this->db->prepare('INSERT INTO categories (name) VALUES (?)');
        $stmt->execute([$name]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, string $name): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE categories SET name = ?, updated_at = datetime('now', 'localtime')
             WHERE id = ? AND deleted_at IS NULL"
        );
        return $stmt->execute([$name, $id]);
    }

    public function softDelete(int $id): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE categories
             SET deleted_at = datetime('now', 'localtime'), updated_at = datetime('now', 'localtime')
             WHERE id = ? AND deleted_at IS NULL"
        );
        return $stmt->execute([$id]);
    }

    public function restore(int $id): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE categories SET deleted_at = NULL, updated_at = datetime('now', 'localtime')
             WHERE id = ? AND deleted_at IS NOT NULL"
        );
        return $stmt->execute([$id]);
    }

    public function forceDelete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM categories WHERE id = ?');
        return $stmt->execute([$id]);
    }

    public function hasProducts(int $id): bool
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM products WHERE category_id = ?');
        $stmt->execute([$id]);
        return (int) $stmt->fetchColumn() > 0;
    }
}
