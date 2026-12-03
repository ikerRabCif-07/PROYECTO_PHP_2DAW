<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Entities\Usuario;
use App\Entities\Taller;
use Core\QueryException;
use App\Repositories\TallerRepository;
use App\Repositories\CategoriaRepository;
use App\Services\Imagen;
final class TallerController
{
	public function __construct(
		private ?Usuario $user,
		private TallerRepository $talleres,
		private CategoriaRepository $categorias
	) {}

	public function inicio(): void
	{
		$filtros = [];
		foreach (['autor', 'categoria', 'desde', 'hasta'] as $campo) {
			$filtros[$campo] = input($campo);
		}
		view('talleres/inicio', 'Talleres', [
			'rows' => $this->talleres->buscar(trim(input('q')), $filtros),
			'categorias' => $this->categorias->todas()
		]);
	}

	private function solicitado(): Taller
	{
		$id = input('id');
		if (!ctype_digit($id)) fail(404);
		$row = $this->talleres->porId($id);
		if (!$row) fail(404);
		return $row;
	}

	public function detalle(): void
	{
		$row = $this->solicitado();
		view('talleres/detalle', $row->titulo, [
			'row' => $row,
			'inscrito' => $this->user && $this->talleres->estaInscrito($this->user->id, $row->id)
		]);
	}

	private function editable(): Taller
	{
		$taller = $this->solicitado();
		if (!$taller->editablePor($this->user)) fail(403);
		return $taller;
	}

	public function gestion(): void
	{
		$admin = $this->user->rol === 'ROLE_ADMIN';
		$rows = $this->talleres->buscar('', $admin ? [] : ['autor' => (string)$this->user->id]);
		view('talleres/mis-talleres', $admin ? 'Gestión de talleres' : 'Mis talleres', ['rows' => $rows]);
	}

	public function inscripciones(): void
	{
		view('inscripciones/mis-inscripciones', 'Mis inscripciones', ['rows' => $this->talleres->inscripciones($this->user->id)]);
	}

	public function inscribir(): void
	{
		$taller = $this->solicitado();
		try {
			$this->talleres->inscribir($this->user->id, $taller->id);
		} catch (QueryException $error) {
			if ($error->getCode() === 1452) fail(404);
			if ($error->getCode() !== 1062) throw $error;
		}
		redirect('/mis-inscripciones');
	}

	public function eliminar(): void
	{
		$taller = $this->editable();
		if (!$this->talleres->eliminarSinInscripciones($taller->id)) {
			invalid('No se puede eliminar un taller con inscripciones.');
		}
		redirect('/mis-talleres');
	}

	public function crear(): void
	{
		$this->formulario(null);
	}

	public function editar(): void
	{
		$this->formulario($this->editable());
	}

	private function formulario(?Taller $row): void
	{
		if ($_SERVER['REQUEST_METHOD'] === 'GET') {
			view('talleres/formulario', $row ? 'Editar taller' : 'Añadir taller', [
				'categorias' => $this->categorias->todas(), 'row' => $row
			]);
			return;
		}
		$title=trim(input('titulo'));
		$description=trim(input('descripcion'));
		$cat=input('categoria');
		$date=input('fecha');
		if ($title==='' || mb_strlen($title)>160 || $description==='' || strlen($description)>65000 || !dateValid($date) || !ctype_digit($cat) || !$this->categorias->existe((int)$cat)) {
			invalid();
		}
		$image=Imagen::guardar(false);
		$datos = [
			'titulo' => $title, 'descripcion' => $description, 'categoria_id' => $cat,
			'fecha' => $date, 'imagen' => $image, 'miniatura' => $image ? 'mini-'.$image : null,
		];
		if ($row) {
			$this->talleres->actualizar($row->id, $datos);
			redirect('/mis-talleres');
		}
		$this->talleres->crear($datos + ['autor_id' => $this->user->id]);
		$_SESSION['notice']='Taller añadido correctamente.';
		redirect('/crear-taller');
	}
}
