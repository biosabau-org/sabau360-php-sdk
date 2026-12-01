<?php

namespace Sabau360\SDK\Auth;

/**
 * Resuelve la URL base de autenticación (uso interno del SDK).
 *
 * @internal
 */
final class AuthUrl
{
    public const DEFAULT = 'https://auth.sabau360.net';

    /**
     * SABAU360_AUTH_URL sin barra final; si no está definida, está vacía,
     * solo tiene espacios o vale "0", se usa la URL por defecto.
     */
    public static function resolve(): string
    {
        $value = trim((string) getenv('SABAU360_AUTH_URL'));

        if ($value === '' || $value === '0') {
            $value = self::DEFAULT;
        }

        return rtrim($value, '/');
    }
}
