<?php
declare(strict_types=1);

namespace Core;

final class Router
{
	public function dispatch(array $routes, ?\App\Entities\Usuario $user): void
	{
		$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
		$route = $routes[$_SERVER['REQUEST_METHOD']][$path] ?? null;
		if (!$route) {
			fail(404);
		}
		[$role, $action] = $route;
		if ($role === 'guest' && $user) {
			redirect('/crear-taller');
		}
		if (str_starts_with($role, 'ROLE_') && !$user) {
			redirect('/login');
		}
		if ($role === 'ROLE_ADMIN' && $user->rol !== $role) {
			fail(403);
		}
		if ($_SERVER['REQUEST_METHOD'] === 'POST' && !hash_equals($_SESSION['token'], input('token'))) {
			fail(403);
		}
		$action();
	}
}
