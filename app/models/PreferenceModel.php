<?php

namespace app\models;

class PreferenceModel
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function get(int $userId): array
    {
        $stmt = $this->db->prepare('SELECT * FROM user_preferences WHERE user_id = ?');
        $stmt->execute([$userId]);
        $row = $stmt->fetch();
        if (!$row) {
            $this->db->prepare(
                "INSERT OR IGNORE INTO user_preferences (user_id, locale, notifications_enabled, updated_at)
                 VALUES (?, 'fr', 1, datetime('now', 'localtime'))"
            )->execute([$userId]);
            $stmt->execute([$userId]);
            $row = $stmt->fetch();
        }

        return [
            'locale' => (string) ($row['locale'] ?? 'fr'),
            'notifications_enabled' => (int) ($row['notifications_enabled'] ?? 1),
        ];
    }

    public function update(int $userId, string $locale, int $notifications): void
    {
        $stmt = $this->db->prepare(
            "INSERT INTO user_preferences (user_id, locale, notifications_enabled, updated_at)
             VALUES (?, ?, ?, datetime('now', 'localtime'))
             ON CONFLICT(user_id) DO UPDATE SET
                 locale = excluded.locale,
                 notifications_enabled = excluded.notifications_enabled,
                 updated_at = excluded.updated_at"
        );
        $stmt->execute([$userId, $locale, $notifications ? 1 : 0]);
    }
}
