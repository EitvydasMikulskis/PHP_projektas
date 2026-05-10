<?php
require_once __DIR__ . '/Crypto.php';

class PasswordEntry
{
    public function __construct(private PDO $db) {}

    public function create(int $userId, string $title, string $plainPassword, string $masterKey): void
    {
        $encrypted = Crypto::encrypt($plainPassword, $masterKey);

        $stmt = $this->db->prepare(
            'INSERT INTO password_entries (user_id, title, encrypted_password, password_iv) VALUES (?, ?, ?, ?)'
        );
        $stmt->execute([$userId, $title, $encrypted['ciphertext'], $encrypted['iv']]);
    }

    public function allForUser(int $userId, string $masterKey): array
    {
        $stmt = $this->db->prepare('SELECT * FROM password_entries WHERE user_id = ? ORDER BY created_at DESC');
        $stmt->execute([$userId]);
        $entries = $stmt->fetchAll();

        foreach ($entries as &$entry) {
            $entry['password'] = Crypto::decrypt($entry['encrypted_password'], $entry['password_iv'], $masterKey);
        }

        return $entries;
    }
}
