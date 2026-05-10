<?php
require_once __DIR__ . '/Crypto.php';

class User
{
    public function __construct(private PDO $db) {}

    public function register(string $username, string $plainPassword): void
    {
        if (strlen($plainPassword) < 8) {
            throw new InvalidArgumentException('Puslapio slaptažodis turi būti bent 8 simbolių.');
        }

        $passwordHash = password_hash($plainPassword, PASSWORD_DEFAULT);
        $masterKey = base64_encode(random_bytes(32));
        $encryptedMasterKey = Crypto::encrypt($masterKey, $plainPassword);

        $stmt = $this->db->prepare(
            'INSERT INTO users (username, password_hash, encrypted_master_key, master_key_iv) VALUES (?, ?, ?, ?)'
        );
        $stmt->execute([
            $username,
            $passwordHash,
            $encryptedMasterKey['ciphertext'],
            $encryptedMasterKey['iv'],
        ]);
    }

    public function login(string $username, string $plainPassword): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE username = ?');
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($plainPassword, $user['password_hash'])) {
            return null;
        }

        $masterKey = Crypto::decrypt($user['encrypted_master_key'], $user['master_key_iv'], $plainPassword);

        return [
            'id' => (int) $user['id'],
            'username' => $user['username'],
            'master_key' => $masterKey,
        ];
    }
}
