<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Entities\Categoria;
use Core\QueryBuilder;
use PDO;

final class CategoriaRepository extends QueryBuilder
{
    public function todas(): array
    {
        return $this->query('SELECT id, nombre FROM categorias ORDER BY nombre')->fetchAll(PDO::FETCH_CLASS, Categoria::class);
    }

    public function existe(int $id): bool
    {
        return $this->find('categorias', Categoria::class, $id) !== null;
    }
}
