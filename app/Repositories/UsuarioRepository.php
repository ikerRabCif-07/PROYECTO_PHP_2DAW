<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Entities\Usuario;
use Core\QueryBuilder;

final class UsuarioRepository extends QueryBuilder
{
    public function crearUsuario(string $nick, string $email, string $hash): void
    {
        $this->insert('usuarios', ['nick' => $nick, 'email' => $email, 'clave' => $hash]);
    }

    public function buscarPorEmail(string $email): ?Usuario
    {
        return $this->query('SELECT * FROM usuarios WHERE email = ?', [$email])->fetchObject(Usuario::class) ?: null;
    }

    public function porId(int $id): ?Usuario
    {
        return $this->find('usuarios', Usuario::class, $id);
    }

    public function listar(string $rol): array
    {
        $where = $rol === '' ? '' : ' WHERE rol = ?';
        return $this->query('SELECT id, nick, email, rol FROM usuarios'.$where.' ORDER BY nick', $rol === '' ? [] : [$rol])->fetchAll();
    }

    public function cambiarAvatar(int $id, string $avatar): void
    {
        $this->query('UPDATE usuarios SET avatar = ? WHERE id = ?', [$avatar, $id]);
    }

    public function cambiarClave(int $id, string $hash): void
    {
        $this->query('UPDATE usuarios SET clave = ? WHERE id = ?', [$hash, $id]);
    }

    public function cambiarRol(int $id, string $rol): void
    {
        $this->query('UPDATE usuarios SET rol = ? WHERE id = ?', [$rol, $id]);
    }

    public function eliminarSinActividad(int $id): bool
    {
        return $this->query('DELETE FROM usuarios WHERE id = ? AND NOT EXISTS
            (SELECT 1 FROM talleres WHERE autor_id = ?) AND NOT EXISTS
            (SELECT 1 FROM inscripciones WHERE usuario_id = ?)', [$id, $id, $id])->rowCount() > 0;
    }
}
