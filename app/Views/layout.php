<?php declare(strict_types=1); ?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title) ?> · Taller Abierto</title>
    <link rel="stylesheet" href="/vistas.css">
</head>
<body>
<a class="skip" href="#contenido">Saltar al contenido</a>
<header class="bar">
    <a class="brand" href="/">Taller Abierto<span>.</span></a>
    <nav aria-label="Principal"><a href="/">Catálogo</a><a href="/?vista=login">Entrar</a><a href="/?vista=registro">Registrarse</a></nav>
</header>
<main id="contenido"><?php require __DIR__ . '/' . $template . '.php'; ?></main>
<footer><strong>Taller Abierto</strong>
    <details><summary>Previsualizar zona privada</summary>
        <nav aria-label="Vistas privadas de muestra"><a href="/?vista=mis-talleres">Mis talleres</a><a href="/?vista=inscripciones">Mis inscripciones</a><a href="/?vista=perfil">Mi perfil</a><a href="/?vista=usuarios">Usuarios</a></nav>
    </details>
</footer>
</body>
</html>
