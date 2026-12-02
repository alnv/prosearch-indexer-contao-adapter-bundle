<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Security;

/**
 * Symmetric encryption of secrets stored in the database (bluebot API keys), libsodium secretbox
 * (XSalsa20-Poly1305) with a random nonce per value.
 *
 * The key is derived from "embeddings.secret" (PROSEARCH_SECRET_KEY) or, if empty, from kernel.secret.
 * Changing that value makes stored secrets unreadable: decrypt() then returns null and the keys have
 * to be entered again.
 *
 * Stored format: "enc:v1:" + base64(nonce . ciphertext). Values without the prefix are returned as
 * they are (plain text entered before encryption existed).
 */
final class SecretBox
{
    public const string PREFIX = 'enc:v1:';

    private readonly string $key;

    public function __construct(#[\SensitiveParameter] string $secret, #[\SensitiveParameter] string $fallbackSecret = '')
    {
        $secret = '' !== trim($secret) ? $secret : $fallbackSecret;

        if ('' === $secret) {
            throw new \InvalidArgumentException('SecretBox needs a secret (PROSEARCH_SECRET_KEY or kernel.secret).');
        }

        $this->key = sodium_crypto_generichash('prosearch-credentials|' . $secret, '', SODIUM_CRYPTO_SECRETBOX_KEYBYTES);
    }

    public function encrypt(#[\SensitiveParameter] string $plain): string
    {
        if ('' === $plain) {
            return '';
        }

        $nonce = random_bytes(SODIUM_CRYPTO_SECRETBOX_NONCEBYTES);

        return self::PREFIX . base64_encode($nonce . sodium_crypto_secretbox($plain, $nonce, $this->key));
    }

    /**
     * @return string|null null if the value is encrypted with another key or damaged
     */
    public function decrypt(string $stored): ?string
    {
        if ('' === $stored || !self::isEncrypted($stored)) {
            return $stored;
        }

        $raw = base64_decode(substr($stored, \strlen(self::PREFIX)), true);

        if (false === $raw || \strlen($raw) <= SODIUM_CRYPTO_SECRETBOX_NONCEBYTES) {
            return null;
        }

        $plain = sodium_crypto_secretbox_open(substr($raw, SODIUM_CRYPTO_SECRETBOX_NONCEBYTES), substr($raw, 0, SODIUM_CRYPTO_SECRETBOX_NONCEBYTES), $this->key);

        return false === $plain ? null : $plain;
    }

    public static function isEncrypted(string $value): bool
    {
        return str_starts_with($value, self::PREFIX);
    }

    /**
     * "sk_live_abcdef…1234" → "sk_live_…1234" for messages (never the full key).
     */
    public static function mask(#[\SensitiveParameter] string $secret): string
    {
        if ('' === $secret) {
            return '';
        }

        $prefix = preg_match('/^([a-z]+_[a-z]+_)/i', $secret, $m) ? $m[1] : '';

        return $prefix . '…' . (\strlen($secret) > 12 ? substr($secret, -4) : '');
    }
}
