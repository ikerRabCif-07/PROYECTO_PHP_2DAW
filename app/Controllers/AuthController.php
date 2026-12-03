<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Entities\Usuario;
use Core\QueryException;
use App\Repositories\UsuarioRepository;

final class AuthController
{
	public function __construct(private UsuarioRepository $usuarios) {}

	public function login(): void
	{
		if ($_SERVER['REQUEST_METHOD']==='GET') {
			view('auth/login','Iniciar sesión');
			return;
		}
		$user = $this->usuarios->buscarPorEmail(trim(input('email')));
		if (!$user || !password_verify(input('password'),$user->clave)) {
			invalid('El correo o la contraseña son incorrectos.');
		}
		$this->session($user);
	}

	private function session(Usuario $user): never
	{
		session_regenerate_id(true);
		$_SESSION = ['usuario_id'=>(int)$user->id,'token'=>bin2hex(random_bytes(32))];
		redirect('/crear-taller');
	}

	public function registro(): void
	{
		if ($_SERVER['REQUEST_METHOD']==='GET') {
			$_SESSION['captcha'] = (string)random_int(100000,999999);
			view('auth/registro','Registrarse');
			return;
		}
		$captcha = $_SESSION['captcha'] ?? '';
		unset($_SESSION['captcha']);
		if (!$captcha || !hash_equals($captcha,input('captcha'))) {
			invalid('Código incorrecto. Prueba con la nueva imagen.');
		}
		$nick=trim(input('nick'));
		$email=trim(input('email'));
		$pwd=input('password');
		if (!$nick || mb_strlen($nick)>60 || strlen($email)>190 || !filter_var($email,FILTER_VALIDATE_EMAIL)) {
			invalid();
		}
		validatePassword($pwd,input('confirmacion'));
		$repo = $this->usuarios;
		try {
			$repo->crearUsuario($nick,$email,password_hash($pwd,PASSWORD_DEFAULT));
		} catch (QueryException $e) {
			if ($e->getCode()==1062) {
				invalid('Nombre o correo ya registrado.');
			}
			throw $e;
		}
		$this->session($repo->buscarPorEmail($email));
	}

	public function captcha(): void
	{
		$im=imagecreatetruecolor(115,34);
		imagefill($im,0,0,imagecolorallocate($im,230,240,215));
		imagestring($im,5,21,9,$_SESSION['captcha'] ?? '',imagecolorallocate($im,35,49,40));
		header('Content-Type: image/png');
		header('Cache-Control: no-store');
		imagepng($im);
	}
}
