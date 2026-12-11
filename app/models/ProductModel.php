<?php

namespace app\models;

class ProductModel
{
    private $db;

    private const SORTS = [
        'name' => 'p.name',
        'price' => 'p.price',
        'stock' => 'p.stock',
        'category' => 'c.name',
        'created_at' => 'p.created_at',
    ];

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function paginate(
        string $search,
        int $categoryId,
        string $sort,
        string $direction,
        int $limit,
        int $offset,
        bool $trash = false,
        bool $lowStock = false
    ): array {
        [$where, $params] = $this->buildWhere($search, $categoryId, $trash, $lowStock);
        $sortColumn = self::SORTS[$sort] ?? self::SORTS['name'];
        $direction = strtolower($direction) === 'desc' ? 'DESC' : 'ASC';

        $sql = 'SELECT p.*, c.name AS category_name
                FROM products p
                JOIN categories c ON c.id = p.category_id '
            . $where
            . ' ORDER BY ' . $sortColumn . ' ' . $direction . ', p.name ASC'
            . ' LIMIT ' . $limit . ' OFFSET ' . $offset;

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function count(string $search, int $categoryId, bool $trash = false, bool $lowStock = false): int
    {
        [$where, $params] = $this->buildWhere($search, $categoryId, $trash, $lowStock);
        $stmt = $this->db->prepare(
            'SELECT COUNT(*) FROM products p JOIN categories c ON c.id = p.category_id ' . $where
        );
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }

    public function trashed(): array
    {
        return $this->db->query(
            'SELECT p.*, c.name AS category_name FROM products p
             JOIN categories c ON c.id = p.category_id
             WHERE p.deleted_at IS NOT NULL ORDER BY p.deleted_at DESC, p.name ASC'
        )->fetchAll();
    }

    public function lowStock(): array
    {
        return $this->db->query(
            'SELECT p.id, p.name, p.stock, c.name AS category_name
             FROM products p JOIN categories c ON c.id = p.category_id
             WHERE p.deleted_at IS NULL AND c.deleted_at IS NULL AND p.stock <= 5
             ORDER BY p.stock ASC, p.name ASC'
        )->fetchAll();
    }

    public function allActive(): array
    {
        return $this->db->query(
            'SELECT p.id, p.name, p.price, p.stock, c.name AS category_name
             FROM products p
             JOIN categories c ON c.id = p.category_id
             WHERE p.deleted_at IS NULL AND c.deleted_at IS NULL
             ORDER BY c.name ASC, p.name ASC'
        )->fetchAll();
    }

    public function getById(int $id, bool $withDeleted = false): ?array
    {
        $sql = 'SELECT p.*, c.name AS category_name
                FROM products p
                JOIN categories c ON c.id = p.category_id
                WHERE p.id = ?';
        if (!$withDeleted) {
            $sql .= ' AND p.deleted_at IS NULL';
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        $product = $stmt->fetch();
        return $product ?: null;
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO products (category_id, name, description, price, stock)
             VALUES (?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $data['category_id'],
            $data['name'],
            $data['description'] !== '' ? $data['description'] : null,
            $data['price'],
            $data['stock'],
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE products
             SET category_id = ?, name = ?, description = ?, price = ?, stock = ?,
                 updated_at = datetime('now', 'localtime')
             WHERE id = ? AND deleted_at IS NULL"
        );
        return $stmt->execute([
            $data['category_id'],
            $data['name'],
            $data['description'] !== '' ? $data['description'] : null,
            $data['price'],
            $data['stock'],
            $id,
        ]);
    }

    public function softDelete(int $id): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE products
             SET deleted_at = datetime('now', 'localtime'), updated_at = datetime('now', 'localtime')
             WHERE id = ? AND deleted_at IS NULL"
        );
        return $stmt->execute([$id]);
    }

    public function restore(int $id): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE products SET deleted_at = NULL, updated_at = datetime('now', 'localtime')
             WHERE id = ? AND deleted_at IS NOT NULL"
        );
        return $stmt->execute([$id]);
    }

    public function forceDelete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM products WHERE id = ?');
        return $stmt->execute([$id]);
    }

    public function hasOrderLines(int $id): bool
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM order_lines WHERE product_id = ?');
        $stmt->execute([$id]);
        return (int) $stmt->fetchColumn() > 0;
    }

    private function buildWhere(string $search, int $categoryId, bool $trash, bool $lowStock = false): array
    {
        $conditions = [$trash ? 'p.deleted_at IS NOT NULL' : 'p.deleted_at IS NULL'];
        $params = [];

        if ($search !== '') {
            $conditions[] = "(p.name LIKE ? ESCAPE '\\' OR p.description LIKE ? ESCAPE '\\' OR c.name LIKE ? ESCAPE '\\')";
            $term = '%' . str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $search) . '%';
            array_push($params, $term, $term, $term);
        }

        if ($lowStock) {
            $conditions[] = 'p.stock <= 5';
        }

        if ($categoryId > 0) {
            $conditions[] = 'p.category_id = ?';
            $params[] = $categoryId;
        }

        return ['WHERE ' . implode(' AND ', $conditions), $params];
    }
}
