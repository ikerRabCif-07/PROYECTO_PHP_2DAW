<?php
declare(strict_types=1);

namespace Core;

use OutOfBoundsException;

final class App
{
    private static array $services = [];

    public static function bind(string $key, mixed $value): void
    {
        self::$services[$key] = $value;
    }

    public static function get(string $key): mixed
    {
        if (!array_key_exists($key, self::$services)) {
            throw new OutOfBoundsException("Servicio sin registrar: $key");
        }
        return self::$services[$key];
    }
}
