<?php
declare(strict_types=1);

namespace Database;

use PDO;

final class Connection
{
    public function __construct(private array $config) {}

    private ?PDO $pdo = null;

    public function conectar(): PDO
    {
        $config = $this->config;
        return $this->pdo ??= new PDO($config['dsn'], $config['user'], $config['password'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }
}
