<?php
declare(strict_types=1);

namespace App\Entities;

final class Taller
{
    public function editablePor(Usuario $usuario): bool
    {
        return $this->autor_id === $usuario->id || $usuario->rol === 'ROLE_ADMIN';
    }

    public int $id;
    public int $autor_id;
    public int $categoria_id;
    public string $titulo;
    public string $descripcion;
    public string $fecha;
    public ?string $imagen;
    public ?string $miniatura;
    public string $nick;
    public ?string $avatar;
    public string $categoria;
}
