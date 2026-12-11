<?php

namespace app\models;

class CustomerModel
{
    private $db;

    private const SORTS = [
        'name' => 'c.name',
        'email' => 'c.email',
        'phone' => 'c.phone',
        'created_at' => 'c.created_at',
    ];

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function paginate(
        string $search,
        string $sort,
        string $direction,
        int $limit,
        int $offset,
        bool $trash = false
    ): array {
        [$where, $params] = $this->buildWhere($search, $trash);
        $sortColumn = self::SORTS[$sort] ?? self::SORTS['name'];
        $direction = strtolower($direction) === 'desc' ? 'DESC' : 'ASC';

        $sql = 'SELECT c.* FROM customers c ' . $where
            . ' ORDER BY ' . $sortColumn . ' ' . $direction . ' LIMIT ' . $limit . ' OFFSET ' . $offset;
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function count(string $search, bool $trash = false): int
    {
        [$where, $params] = $this->buildWhere($search, $trash);
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM customers c ' . $where);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }

    public function trashed(): array
    {
        return $this->db->query(
            'SELECT * FROM customers WHERE deleted_at IS NOT NULL ORDER BY deleted_at DESC, name ASC'
        )->fetchAll();
    }

    public function allActive(): array
    {
        return $this->db->query(
            'SELECT id, name, phone, email FROM customers WHERE deleted_at IS NULL ORDER BY name ASC'
        )->fetchAll();
    }

    public function getById(int $id, bool $withDeleted = false): ?array
    {
        $sql = 'SELECT * FROM customers WHERE id = ?';
        if (!$withDeleted) {
            $sql .= ' AND deleted_at IS NULL';
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        $customer = $stmt->fetch();
        return $customer ?: null;
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO customers (name, phone, email) VALUES (?, ?, ?)'
        );
        $stmt->execute([
            $data['name'],
            $data['phone'] !== '' ? $data['phone'] : null,
            $data['email'] !== '' ? $data['email'] : null,
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE customers
             SET name = ?, phone = ?, email = ?, updated_at = datetime('now', 'localtime')
             WHERE id = ? AND deleted_at IS NULL"
        );
        return $stmt->execute([
            $data['name'],
            $data['phone'] !== '' ? $data['phone'] : null,
            $data['email'] !== '' ? $data['email'] : null,
            $id,
        ]);
    }

    public function softDelete(int $id): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE customers
             SET deleted_at = datetime('now', 'localtime'), updated_at = datetime('now', 'localtime')
             WHERE id = ? AND deleted_at IS NULL"
        );
        return $stmt->execute([$id]);
    }

    public function restore(int $id): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE customers
             SET deleted_at = NULL, updated_at = datetime('now', 'localtime')
             WHERE id = ? AND deleted_at IS NOT NULL"
        );
        return $stmt->execute([$id]);
    }

    public function forceDelete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM customers WHERE id = ?');
        return $stmt->execute([$id]);
    }

    public function hasOrders(int $id): bool
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM orders WHERE customer_id = ?');
        $stmt->execute([$id]);
        return (int) $stmt->fetchColumn() > 0;
    }

    private function buildWhere(string $search, bool $trash): array
    {
        $conditions = [$trash ? 'c.deleted_at IS NOT NULL' : 'c.deleted_at IS NULL'];
        $params = [];

        if ($search !== '') {
            $conditions[] = "(c.name LIKE ? ESCAPE '\\' OR c.phone LIKE ? ESCAPE '\\' OR c.email LIKE ? ESCAPE '\\')";
            $term = $this->likeTerm($search);
            array_push($params, $term, $term, $term);
        }

        return ['WHERE ' . implode(' AND ', $conditions), $params];
    }

    private function likeTerm(string $search): string
    {
        return '%' . str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $search) . '%';
    }
}
