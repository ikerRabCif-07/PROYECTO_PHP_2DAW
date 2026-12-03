<?php
declare(strict_types=1);

namespace Core;

use Database\Connection;
use InvalidArgumentException;
use PDOException;
use PDOStatement;

class QueryBuilder
{
    public function __construct(private Connection $connection) {}

    protected function query(string $sql, array $params = []): PDOStatement
    {
        try {
            $stmt = $this->connection->conectar()->prepare($sql);
            $stmt->execute($params);
            return $stmt;
        } catch (PDOException $error) {
            throw new QueryException('No se pudo completar la consulta.', (int)($error->errorInfo[1] ?? 0), $error);
        }
    }

    private function identifier(string $name): string
    {
        if (!preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*$/D', $name)) {
            throw new InvalidArgumentException('Identificador SQL inválido.');
        }
        return $name;
    }

    protected function insert(string $table, array $data): void
    {
        if (!$data) throw new InvalidArgumentException('Faltan datos para insertar.');
        $columns = array_map([$this, 'identifier'], array_keys($data));
        $fields = implode(', ', $columns);
        $parameters = implode(', ', array_fill(0, count($columns), '?'));
        $table = $this->identifier($table);
        $this->query("INSERT INTO $table ($fields) VALUES ($parameters)", array_values($data));
    }

    protected function find(string $table, string $entity, int $id): ?object
    {
        $table = $this->identifier($table);
        return $this->query("SELECT * FROM $table WHERE id = ?", [$id])->fetchObject($entity) ?: null;
    }
}
