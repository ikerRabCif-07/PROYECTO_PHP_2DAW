<?php
declare(strict_types=1);

function config(string $key, mixed $default = null): mixed
{
    $value = \Core\App::get('config');
    foreach (explode('.', $key) as $part) {
        if (!is_array($value) || !array_key_exists($part, $value)) return $default;
        $value = $value[$part];
    }
    return $value;
}

function h(mixed $v): string { return htmlspecialchars((string)$v, ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8'); }
function input(string $key): string {
    $data = $_SERVER['REQUEST_METHOD'] === 'POST' ? $_POST : $_GET;
    return is_string($data[$key] ?? null) ? $data[$key] : '';
}
function redirect(string $path): never { header('Location: '.$path,true,303); exit; }
function fail(int $code): never {
    http_response_code($code);
    $title = match($code) {
        403 => 'Acceso no autorizado',
        404 => 'Página no encontrada',
        default => 'Error del servidor'
    };
    require dirname(__DIR__).'/app/Views/errores/'.$code.'.view.php';
    exit;
}
function invalid(?string $message=null): never {
    throw new DomainException($message ?? 'Revisa los datos del formulario.');
}
function view(string $file,string $title,array $data=[]): void {
    extract($data, EXTR_SKIP);
    require dirname(__DIR__).'/app/Views/layout.view.php';
}
function csrf(): void { echo '<input type="hidden" name="token" value="'.h($_SESSION['token']).'">'; }
function field(string $name,string $label,string $type='text',string $value='',bool $required=true): void {
    echo '<label>'.h($label).'<input type="'.h($type).'" name="'.h($name).'" value="'.h($value).'"'.($required?' required':'').'></label>';
}
function button(string $label): void { echo '<button>'.h($label).'</button>'; }
function linkTo(string $url,string $label): void { echo '<a href="'.h($url).'">'.h($label).'</a>'; }
function categories(array $categorias, string $active,bool $all=false): void {
    echo '<label>'.'Categoría'.'<select name="categoria">';
    if ($all) echo '<option value="">'.'Todas'.'</option>';
    foreach ($categorias as $row) {
        $c=(string)$row->id; echo '<option value="'.$c.'"'.($c===$active?' selected':'').'>'.h($row->nombre).'</option>';
    }
    echo '</select></label>';
}
function asset(?string $name,bool $avatar=false): string {
    if ($name && basename($name) === $name && is_file(dirname(__DIR__).'/public/uploads/'.$name)) {
        return '/uploads/'.rawurlencode($name);
    }
    return '/assets/'.($avatar?'avatar':'taller').'.svg';
}
function dateValid(string $date): bool {
    $parsed = DateTimeImmutable::createFromFormat('!Y-m-d',$date);
    return $parsed && $parsed->format('Y-m-d') === $date && $date >= '1000-01-01';
}
function validatePassword(string $pwd,string $confirm): void {
    if (mb_strlen($pwd)<8 || strlen($pwd)>72 || str_contains($pwd,"\0") || !hash_equals($pwd,$confirm))
        invalid('Comprueba la confirmación y usa al menos 8 caracteres y hasta 72 bytes.');
}
