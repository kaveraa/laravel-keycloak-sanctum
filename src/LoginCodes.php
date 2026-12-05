<?php

declare(strict_types=1);

namespace Kaveraa\KeycloakSanctum;

use Illuminate\Contracts\Cache\Repository as Cache;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Contracts\Encryption\Encrypter;
use Illuminate\Support\Str;

/**
 * One-time codes sent to the frontend after the Keycloak login.
 * The frontend exchanges the code for a Sanctum token: the token never appears in a URL.
 */
class LoginCodes
{
    public function __construct(
        private readonly Cache $cache,
        private readonly Encrypter $encrypter,
        private readonly int $ttl,
    ) {
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function create(array $payload): string
    {
        $code = Str::random(64);
        $this->cache->put($this->key($code), $this->encrypter->encrypt($payload + ['issued_at' => time()]), $this->ttl);

        return $code;
    }

    /**
     * Returns the data of the code and deletes it (a code is used only once).
     *
     * @return array<string, mixed>|null null if the code is unknown, already used or expired
     */
    public function consume(string $code): ?array
    {
        $key = $this->key($code);

        // add() is atomic on shared stores, so two parallel requests cannot both use the code
        if (! $this->cache->add($key.':used', true, $this->ttl)) {
            return null;
        }

        $encrypted = $this->cache->pull($key);

        try {
            $payload = is_string($encrypted) ? $this->encrypter->decrypt($encrypted) : null;
        } catch (DecryptException) {
            return null;
        }

        return is_array($payload) && ! $this->revokedSince($payload) ? $payload : null;
    }

    /**
     * Invalidates the codes not exchanged yet for a Keycloak session (or user, without session).
     */
    public function revoke(?string $sid, ?string $sub): void
    {
        [$type, $value] = $sid !== null && $sid !== '' ? ['sid', $sid] : ['sub', $sub];

        if ($value !== null && $value !== '') {
            $this->cache->put($this->revokedKey($type, $value), time(), $this->ttl);
        }
    }

    /**
     * @param array<string, mixed> $payload
     */
    private function revokedSince(array $payload): bool
    {
        foreach (['sid', 'sub'] as $type) {
            $value = $payload[$type] ?? null;
            $revokedAt = is_string($value) && $value !== '' ? $this->cache->get($this->revokedKey($type, $value)) : null;

            if (is_int($revokedAt) && $revokedAt >= (int) ($payload['issued_at'] ?? 0)) {
                return true;
            }
        }

        return false;
    }

    private function revokedKey(string $type, string $value): string
    {
        return 'keycloak-sanctum:revoked:'.$type.':'.hash('sha256', $value);
    }

    private function key(string $code): string
    {
        // Only a hash of the code is stored
        return 'keycloak-sanctum:code:'.hash('sha256', $code);
    }
}
