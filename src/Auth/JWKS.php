<?php

/*
 * This file is part of the Sabau360/SDK package.
 *
 * @author Adrian Zurkiewicz
 * @email adrian@biosabau.com
 * @license MIT
 */

namespace Sabau360\SDK\Auth;

use Firebase\JWT\JWK;
use RuntimeException;


class JWKS
{

    /**
     * 
     * @var array
     */
    protected static array $keys = [];

    /**
     * 
     * @var string
     */
    public readonly string $host;


    /**
     * 
     * @param string|null $host Host explícito; si es null se usa SABAU360_AUTH_URL o el valor por defecto.
     */
    public function __construct(?string $host = null)
    {
        $host ??= AuthUrl::resolve();

        $this->host = trim(rtrim($host, "/"));
    }


    /**
     * 
     * @throws \RuntimeException
     * @return string[]
     */
    public function getPublicKeys(): array
    {

        if (!empty(self::$keys)) {

            return self::$keys;
        }

        self::$keys = [];

        $url = "{$this->host}/.well-known/jwks.json";

        // dd($url);

        $data = file_get_contents($url);
        $data = json_decode($data, true);

        if (!is_array($data) || !$data) {

            throw new RuntimeException("SSL keys not found on {$url}", 1);

        }

        $this->normalizeKeysSet($data); 
        return JWK::parseKeySet($data);



        // foreach ($data as $key => $value) {
            
        //     if (isset($value['crv']) && isset($value['x'])) {

        //         self::$keys[] = "{$value['crv']}:{$value['x']}";

        //     }

        //     if (isset($value['kty']) && $value['kty'] === 'RSA' && isset($value['n']) && isset($value['e'])) {
        //         self::$keys[] = "rsa:{$value['e']}:{$value['n']}";
        //     }
            
        // }

        // return self::$keys;

    }


    /**
     * 
     * @param array $data
     * @return array
     */
    private function normalizeKeysSet(array & $data): array
    {

        if (!isset($data['keys'])) {

            $data['keys'] = $data;
        }      

        foreach ($data['keys'] as & $key) {
            
            if (!isset($key['alg']) && (isset($key['crv']) && isset($key['x']) && $key['crv'] == 'Ed25519')) {

                $key['alg'] = 'EdDSA';

            }

        }

        return $data;

    }


}