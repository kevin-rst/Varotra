<?php

namespace app\models;

use PDO;

class UserPreferenceModel {
    private $db;

    public const DEFAULT_LANGUAGE = 'fr';
    public const SUPPORTED_LANGUAGES = ['fr', 'en', 'mg'];

    public function __construct($db)
    {
        $this->db = $db;
    }

    public static function sanitizeLanguage(?string $language): string
    {
        $lang = strtolower(trim((string) $language));
        return in_array($lang, self::SUPPORTED_LANGUAGES, true) ? $lang : self::DEFAULT_LANGUAGE;
    }

    public function getByUserId(int $userId): array
    {
        $stmt = $this->db->prepare("SELECT user_id, language, updated_at FROM user_preference WHERE user_id = ?");
        $stmt->execute([$userId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            return [
                'user_id' => $userId,
                'language' => self::DEFAULT_LANGUAGE,
            ];
        }

        $row['language'] = self::sanitizeLanguage($row['language'] ?? null);
        return $row;
    }

    public function getLanguageByUserId(int $userId): string
    {
        $pref = $this->getByUserId($userId);
        return $pref['language'];
    }

    public function upsertLanguage(int $userId, string $language): bool
    {
        $lang = self::sanitizeLanguage($language);

        $stmt = $this->db->prepare("
            INSERT INTO user_preference (user_id, language, updated_at)
            VALUES (?, ?, CURRENT_TIMESTAMP)
            ON CONFLICT(user_id) DO UPDATE SET
                language = excluded.language,
                updated_at = CURRENT_TIMESTAMP
        ");

        return $stmt->execute([$userId, $lang]);
    }
}
