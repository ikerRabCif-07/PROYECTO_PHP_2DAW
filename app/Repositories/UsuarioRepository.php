<?php
    declare(strict_types=1);
    require_once 'database/Connection.php';
    final class UsuarioRepository {
        public function __construct(private PDO $pdo) {
        }

        public function crearUsuario(
            string $nick,
            string $email,
            string $hash,
            string $idioma = 'es_ES'
        ): int {
            $sql = 'INSERT INTO usuarios (nick, email, clave, idioma)
                    VALUES (?, ?, ?, ?)';

            $consulta = $this->pdo->prepare($sql);
            $consulta->execute([$nick, $email, $hash, $idioma]);

            return (int) $this->pdo->lastInsertId();
        }
    }