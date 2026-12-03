<?php
declare(strict_types=1);

// Navegación temporal para previsualizar las plantillas antes de conectar el router.
$views = [
    'inicio' => ['talleres/inicio', 'Catálogo'],
    'detalle' => ['talleres/detalle', 'Detalle del taller'],
    'contacto' => ['talleres/contacto', 'Contacto'],
    'formulario' => ['talleres/formulario', 'Edición del taller'],
    'mis-talleres' => ['talleres/mis-talleres', 'Mis talleres'],
    'inscripciones' => ['inscripciones/mis-inscripciones', 'Mis inscripciones'],
    'login' => ['auth/login', 'Iniciar sesión'],
    'registro' => ['auth/registro', 'Registro'],
    'perfil' => ['perfil/perfil', 'Mi perfil'],
    'usuarios' => ['usuarios/gestion', 'Gestión de usuarios'],
    '403' => ['errores/403', 'Acceso restringido'],
    '404' => ['errores/404', 'Página no encontrada'],
    '500' => ['errores/500', 'Error del servidor'],
];
$key = $_GET['vista'] ?? 'inicio';
if (!is_string($key) || !isset($views[$key])) {
    $key = '404';
}
if (in_array($key, ['403', '404', '500'], true)) {
    http_response_code((int) $key);
}
[$template, $title] = $views[$key];
require dirname(__DIR__) . '/app/Views/layout.php';
