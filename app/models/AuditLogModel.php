<?php

namespace app\models;

class AuditLogModel
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function log(?int $userId, ?string $actorName, string $action, ?string $entityType = null, ?int $entityId = null, ?string $description = null): void
    {
        $stmt = $this->db->prepare(
            "INSERT INTO audit_logs (user_id, actor_name, action, entity_type, entity_id, description, created_at)
             VALUES (?, ?, ?, ?, ?, ?, datetime('now', 'localtime'))"
        );
        $stmt->execute([$userId, $actorName, $action, $entityType, $entityId, $description]);
    }

    public function actions(): array
    {
        return $this->db->query('SELECT DISTINCT action FROM audit_logs ORDER BY action ASC')->fetchAll(\PDO::FETCH_COLUMN);
    }

    public function count(array $filters): int
    {
        [$where, $params] = $this->buildWhere($filters);
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM audit_logs a ' . $where);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }

    public function paginate(array $filters, int $limit, int $offset): array
    {
        [$where, $params] = $this->buildWhere($filters);
        $sql = 'SELECT a.*, u.name AS user_name, u.email AS user_email
                FROM audit_logs a LEFT JOIN users u ON u.id = a.user_id '
            . $where . ' ORDER BY a.id DESC LIMIT ' . $limit . ' OFFSET ' . $offset;
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    private function buildWhere(array $filters): array
    {
        $conditions = ['1 = 1'];
        $params = [];

        $action = trim((string) ($filters['action'] ?? ''));
        if ($action !== '') {
            $conditions[] = 'a.action = ?';
            $params[] = $action;
        }

        $userId = (int) ($filters['user_id'] ?? 0);
        if ($userId > 0) {
            $conditions[] = 'a.user_id = ?';
            $params[] = $userId;
        }

        $from = (string) ($filters['date_from'] ?? '');
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $from)) {
            $conditions[] = 'date(a.created_at) >= ?';
            $params[] = $from;
        }

        $to = (string) ($filters['date_to'] ?? '');
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $to)) {
            $conditions[] = 'date(a.created_at) <= ?';
            $params[] = $to;
        }

        return ['WHERE ' . implode(' AND ', $conditions), $params];
    }
}
