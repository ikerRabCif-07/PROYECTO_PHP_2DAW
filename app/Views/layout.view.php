<?php
declare(strict_types=1);
global $user;
?>
<!doctype html>
<html lang="es-ES">
	<head>
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<title><?= h($title) ?> · Taller Abierto</title>
		<link rel="stylesheet" href="/assets/taller.css">
	</head>
	<body>
		<a class="skip" href="#contenido">Saltar al contenido</a>
		<header class="bar">
			<a class="brand" href="/">Taller Abierto<span>.</span></a>
			<nav>
				<?php if ($user): ?>
					<?php linkTo('/crear-taller', 'Añadir taller'); ?>
					<?php linkTo('/mis-talleres', $user->rol === 'ROLE_ADMIN' ? 'Gestión de talleres' : 'Mis talleres'); ?>
					<?php linkTo('/mis-inscripciones', 'Mis inscripciones'); ?>
					<?php if ($user->rol === 'ROLE_ADMIN') linkTo('/usuarios', 'Gestión de usuarios'); ?>
					<?php linkTo('/perfil', 'Mi perfil'); ?>
					<form method="post" action="/salir">
						<?php csrf(); ?>
						<?php button('Salir · '.$user->nick); ?>
					</form>
				<?php else: ?>
					<?php linkTo('/login', 'Iniciar sesión'); ?>
					<?php linkTo('/registro', 'Registrarse'); ?>
				<?php endif; ?>
			</nav>
		</header>
		<main id="contenido">
			<header class="heading">
				<h1><?= h($title) ?></h1>
			</header>
			<?php if (isset($_SESSION['notice'])): ?>
				<p class="panel" role="alert"><?= h($_SESSION['notice']) ?></p>
				<?php unset($_SESSION['notice']); ?>
			<?php endif; ?>
			<?php require __DIR__.'/'.$file.'.view.php'; ?>
		</main>
		<footer>
			<strong>Taller Abierto</strong>
		</footer>
	</body>
</html>
