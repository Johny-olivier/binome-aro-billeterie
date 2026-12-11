<?php

namespace app\models;

class UserModel
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE id = ?');
        $stmt->execute([$id]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    public function create(string $name, string $email, string $plainPassword, string $role = 'utilisateur'): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)'
        );
        $stmt->execute([
            $name,
            $email,
            password_hash($plainPassword, PASSWORD_BCRYPT),
            $role,
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function createPreferenceRow(int $id): void
    {
        $this->db->prepare(
            "INSERT OR IGNORE INTO user_preferences (user_id, locale, notifications_enabled, updated_at)
             VALUES (?, 'fr', 1, datetime('now', 'localtime'))"
        )->execute([$id]);
    }

    public function updateProfile(int $id, string $name, string $email): bool
    {
        $current = $this->findById($id);
        $emailChanged = $current !== null && strcasecmp((string) $current['email'], $email) !== 0;
        if ($emailChanged) {
            // L'ancienne adresse reste active : la nouvelle est seulement mise en attente.
            $stmt = $this->db->prepare(
                "UPDATE users SET name = ?, pending_email = ?, updated_at = datetime('now', 'localtime') WHERE id = ?"
            );
            return $stmt->execute([$name, $email, $id]);
        }

        $stmt = $this->db->prepare(
            "UPDATE users SET name = ?, updated_at = datetime('now', 'localtime') WHERE id = ?"
        );
        return $stmt->execute([$name, $id]);
    }

    public function markEmailVerified(int $id): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE users SET email = COALESCE(pending_email, email), pending_email = NULL,
                              email_verified_at = datetime('now', 'localtime'),
                              updated_at = datetime('now', 'localtime')
             WHERE id = ?"
        );
        return $stmt->execute([$id]);
    }

    public function updatePassword(int $id, string $plainPassword): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE users SET password = ?, updated_at = datetime('now', 'localtime') WHERE id = ?"
        );
        return $stmt->execute([password_hash($plainPassword, PASSWORD_BCRYPT), $id]);
    }

    public function updateRole(int $id, string $role): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE users SET role = ?, updated_at = datetime('now', 'localtime') WHERE id = ?"
        );
        return $stmt->execute([$role, $id]);
    }

    public function all(): array
    {
        return $this->db->query(
            'SELECT id, name, email, role, email_verified_at, created_at FROM users ORDER BY role DESC, name ASC'
        )->fetchAll();
    }

    public function countByRole(string $role): int
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM users WHERE role = ?');
        $stmt->execute([$role]);
        return (int) $stmt->fetchColumn();
    }

    public function emailExists(string $email, ?int $exceptId = null): bool
    {
        if ($exceptId !== null) {
            $stmt = $this->db->prepare('SELECT COUNT(*) FROM users WHERE email = ? AND id <> ?');
            $stmt->execute([$email, $exceptId]);
        } else {
            $stmt = $this->db->prepare('SELECT COUNT(*) FROM users WHERE email = ?');
            $stmt->execute([$email]);
        }
        return (int) $stmt->fetchColumn() > 0;
    }
}
