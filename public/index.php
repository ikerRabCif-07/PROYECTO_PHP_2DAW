<?php
declare(strict_types=1);

use App\Controllers\AuthController;
use App\Controllers\TallerController;
use App\Repositories\UsuarioRepository;
use App\Repositories\CategoriaRepository;
use App\Repositories\TallerRepository;
use Core\App;

ini_set('display_errors','0');
ini_set('log_errors','1');
require dirname(__DIR__).'/core/functions.php';
try {
	require dirname(__DIR__).'/vendor/autoload.php';
	require dirname(__DIR__).'/app/bootstrap.php';

	session_name('taller_abierto');
	session_start(['cookie_httponly'=>true,'cookie_samesite'=>'Lax','use_strict_mode'=>true,'cookie_secure'=>isset($_SERVER['HTTPS']) && $_SERVER['HTTPS']!=='off']);

    $_SESSION['token'] ??= bin2hex(random_bytes(32));

	$usuarios = App::get(UsuarioRepository::class);
	$user = isset($_SESSION['usuario_id']) ? $usuarios->porId((int)$_SESSION['usuario_id']) : null;
	$cuenta = new \App\Controllers\CuentaController($user, $usuarios);
	$auth=new AuthController($usuarios);
	$taller = new TallerController($user, App::get(TallerRepository::class), App::get(CategoriaRepository::class));
	$routes=require dirname(__DIR__).'/app/routes.php';
	(new Core\Router)->dispatch($routes,$user);
} catch (DomainException $error) {
	$_SESSION['notice']=$error->getMessage();
	$path=parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH);

	$destino = match ($path) {
		'/editar' => '/editar?id='.rawurlencode(input('id')),
		'/eliminar' => '/mis-talleres',
		'/inscribir' => '/mis-inscripciones',
		'/login', '/registro', '/crear-taller', '/perfil', '/usuarios' => $path,
		default => '/'
	};
	redirect($destino);
} catch (Throwable $error) {
	error_log((string)$error);
	fail(500);
}
