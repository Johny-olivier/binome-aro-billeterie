<?php

namespace app\models;

class TokenModel
{
    private $db;
    private string $table;

    public function __construct($db, string $kind)
    {
        $this->db = $db;
        $this->table = $kind === 'verification'
            ? 'email_verification_tokens'
            : 'password_reset_tokens';
    }

    public function create(int $userId, int $minutes): string
    {
        $this->invalidateUser($userId);
        $token = bin2hex(random_bytes(32));
        $stmt = $this->db->prepare(
            "INSERT INTO {$this->table} (user_id, token_hash, expires_at, created_at)
             VALUES (?, ?, datetime('now', 'localtime', ?), datetime('now', 'localtime'))"
        );
        $stmt->execute([$userId, hash('sha256', $token), '+' . $minutes . ' minutes']);
        return $token;
    }

    public function findValid(string $token): ?array
    {
        if ($token === '') {
            return null;
        }
        $stmt = $this->db->prepare(
            "SELECT * FROM {$this->table}
             WHERE token_hash = ? AND used_at IS NULL
               AND expires_at > datetime('now', 'localtime')"
        );
        $stmt->execute([hash('sha256', $token)]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function markUsed(int $id): void
    {
        $stmt = $this->db->prepare(
            "UPDATE {$this->table} SET used_at = datetime('now', 'localtime') WHERE id = ?"
        );
        $stmt->execute([$id]);
    }

    public function invalidateUser(int $userId): void
    {
        $stmt = $this->db->prepare(
            "UPDATE {$this->table} SET used_at = datetime('now', 'localtime')
             WHERE user_id = ? AND used_at IS NULL"
        );
        $stmt->execute([$userId]);
    }

    public function countRecent(int $userId, int $minutes = 60): int
    {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM {$this->table}
             WHERE user_id = ? AND created_at > datetime('now', 'localtime', ?)"
        );
        $stmt->execute([$userId, '-' . $minutes . ' minutes']);
        return (int) $stmt->fetchColumn();
    }
}
