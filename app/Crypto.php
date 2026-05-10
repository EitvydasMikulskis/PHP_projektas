<?php
class Crypto
{
    private const CIPHER = 'AES-256-CBC';

    public static function encrypt(string $plainText, string $key): array
    {
        $ivLength = openssl_cipher_iv_length(self::CIPHER);
        $iv = random_bytes($ivLength);
        $aesKey = hash('sha256', $key, true);

        $cipherText = openssl_encrypt($plainText, self::CIPHER, $aesKey, OPENSSL_RAW_DATA, $iv);
        if ($cipherText === false) {
            throw new RuntimeException('Šifravimas nepavyko.');
        }

        return [
            'ciphertext' => base64_encode($cipherText),
            'iv' => base64_encode($iv),
        ];
    }

    public static function decrypt(string $cipherTextBase64, string $ivBase64, string $key): string
    {
        $cipherText = base64_decode($cipherTextBase64, true);
        $iv = base64_decode($ivBase64, true);
        $aesKey = hash('sha256', $key, true);

        if ($cipherText === false || $iv === false) {
            throw new RuntimeException('Netinkami šifruoti duomenys.');
        }

        $plainText = openssl_decrypt($cipherText, self::CIPHER, $aesKey, OPENSSL_RAW_DATA, $iv);
        if ($plainText === false) {
            throw new RuntimeException('Iššifravimas nepavyko.');
        }

        return $plainText;
    }
}
