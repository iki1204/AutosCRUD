<?php
/**
 * Encrypt.php
 *
 * Encriptación reversible (AES-256-GCM) para datos sensibles en sesión.
 *
 */

class Encrypt
{
    private const CIPHER = 'aes-256-gcm';

    // 
    private const APP_KEY = 'CLAVE_SECRETA_MUY_LARGA_Y_UNICA_PARA_LA_APP'; 

    /**
     * Deriva una key binaria de 32 bytes desde APP_KEY.
     */
    private static function key(): string
    {
        return hash('sha256', self::APP_KEY, true);
    }

    /**
     * Encripta un string y devuelve un token base64 seguro para guardar en sesión o BD.
     *
     * @param string $plainText Texto a encriptar
     * @return string Token encriptado en base64
     * @throws Exception
     */
    public static function encrypt(string $plainText): string
    {
        $ivLen = openssl_cipher_iv_length(self::CIPHER);
        if ($ivLen === false) {
            throw new Exception('Cipher no soportado: ' . self::CIPHER);
        }

        $iv  = random_bytes($ivLen);
        $tag = '';

        $cipherText = openssl_encrypt(
            $plainText,
            self::CIPHER,
            self::key(),
            OPENSSL_RAW_DATA,
            $iv,
            $tag,
            '',
            16
        );

        if ($cipherText === false) {
            throw new Exception('Error al encriptar el dato.');
        }

        // Empaquetamos: iv (12 bytes) + tag (16 bytes) + ciphertext
        return base64_encode($iv . $tag . $cipherText);
    }

    /**
     * Desencripta un token generado por encrypt().
     *
     * @param string $token Token encriptado en base64
     * @return string Texto original
     * @throws Exception
     */
    public static function decrypt(string $token): string
    {
        $raw = base64_decode($token, true);
        if ($raw === false) {
            throw new Exception('Token inválido (base64 corrupto).');
        }

        $ivLen  = openssl_cipher_iv_length(self::CIPHER);
        if ($ivLen === false) {
            throw new Exception('Cipher no soportado: ' . self::CIPHER);
        }

        $tagLen = 16;

        if (strlen($raw) < ($ivLen + $tagLen + 1)) {
            throw new Exception('Token inválido (tamaño insuficiente).');
        }

        $iv         = substr($raw, 0, $ivLen);
        $tag        = substr($raw, $ivLen, $tagLen);
        $cipherText = substr($raw, $ivLen + $tagLen);

        $plainText = openssl_decrypt(
            $cipherText,
            self::CIPHER,
            self::key(),
            OPENSSL_RAW_DATA,
            $iv,
            $tag,
            ''
        );

        if ($plainText === false) {
            throw new Exception('No se pudo desencriptar. Key incorrecta o dato corrupto.');
        }

        return $plainText;
    }
}