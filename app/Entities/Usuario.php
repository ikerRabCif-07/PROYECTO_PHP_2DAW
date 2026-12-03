<?php
declare(strict_types=1);

namespace App\Entities;

final class Usuario
{
    public int $id;
    public string $nick;
    public string $email;
    public string $clave;
    public string $rol;
    public ?string $avatar;
}
