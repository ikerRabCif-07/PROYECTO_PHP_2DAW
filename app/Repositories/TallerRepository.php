<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Entities\Taller;
use Core\QueryBuilder;
use PDO;

final class TallerRepository extends QueryBuilder
{
	private const CONSULTA_PUBLICA = 'SELECT t.*, u.nick, u.avatar, c.nombre AS categoria
		FROM talleres t JOIN usuarios u ON u.id = t.autor_id
		JOIN categorias c ON c.id = t.categoria_id';

	public function buscar(string $busqueda, array $filtros): array
	{
		$condiciones = [];
		$valores = [];

		if ($busqueda !== '') {
			$condiciones[] = '(LOCATE(?, t.titulo) > 0 OR LOCATE(?, t.descripcion) > 0)';
			$valores[] = $busqueda;
			$valores[] = $busqueda;
		}

		foreach (['autor' => 't.autor_id = ?', 'categoria' => 't.categoria_id = ?',
			'desde' => 't.fecha >= ?', 'hasta' => 't.fecha <= ?'] as $campo => $condicion) {
			$valor = $filtros[$campo] ?? '';
			if ($valor === '') continue;
			$esFecha = $campo === 'desde' || $campo === 'hasta';
			if ($esFecha ? !dateValid($valor) : !ctype_digit($valor)) {
				$condiciones[] = '1 = 0';
				continue;
			}
			$condiciones[] = $condicion;
			$valores[] = $valor;
		}
		$where = $condiciones ? ' WHERE '.implode(' AND ', $condiciones) : '';
		return $this->query(self::CONSULTA_PUBLICA.$where.' ORDER BY t.fecha, t.id', $valores)
			->fetchAll(PDO::FETCH_CLASS, Taller::class);
	}

	public function porId(string $id): ?Taller
	{
		return $this->query(self::CONSULTA_PUBLICA.' WHERE t.id = ?', [$id])->fetchObject(Taller::class) ?: null;
	}

	public function crear(array $datos): void
	{
		$this->insert('talleres', $datos);
	}

	public function actualizar(int $id, array $datos): void
	{
		$this->query('UPDATE talleres SET titulo=:titulo, descripcion=:descripcion, categoria_id=:categoria_id,
			fecha=:fecha, imagen=COALESCE(:imagen, imagen), miniatura=COALESCE(:miniatura, miniatura)
			WHERE id=:id', $datos + ['id' => $id]);
	}

	public function eliminarSinInscripciones(int $id): bool
	{
		return $this->query('DELETE FROM talleres WHERE id=? AND NOT EXISTS
			(SELECT 1 FROM inscripciones WHERE taller_id=?)', [$id, $id])->rowCount() > 0;
	}

	public function inscribir(int $usuario, int $taller): void
	{
		$this->insert('inscripciones', ['usuario_id' => $usuario, 'taller_id' => $taller]);
	}

	public function estaInscrito(int $usuario, int $taller): bool
	{
		return (bool)$this->query('SELECT 1 FROM inscripciones WHERE usuario_id=? AND taller_id=?',
			[$usuario, $taller])->fetchColumn();
	}

	public function inscripciones(int $usuario): array
	{
		return $this->query(self::CONSULTA_PUBLICA.' JOIN inscripciones i ON i.taller_id=t.id
			WHERE i.usuario_id=? ORDER BY t.fecha, t.id', [$usuario])->fetchAll(PDO::FETCH_CLASS, Taller::class);
	}
}
