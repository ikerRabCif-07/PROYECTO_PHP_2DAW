<?php
declare(strict_types=1);

$get=[
	'/'=>['public',[$taller,'inicio']],
	'/taller'=>['public',[$taller,'detalle']],
	'/login'=>['guest',[$auth,'login']],
	'/registro'=>['guest',[$auth,'registro']],
	'/captcha'=>['guest',[$auth,'captcha']],
	'/perfil'=>['ROLE_USER',[$cuenta,'perfil']],
	'/mis-talleres'=>['ROLE_USER',[$taller,'gestion']],
	'/editar'=>['ROLE_USER',[$taller,'editar']],
	'/mis-inscripciones'=>['ROLE_USER',[$taller,'inscripciones']],
	'/usuarios'=>['ROLE_ADMIN',[$cuenta,'usuarios']],
	'/crear-taller'=>['ROLE_USER',[$taller,'crear']]
];

$post=array_intersect_key($get,array_flip(['/login','/registro','/crear-taller','/editar','/usuarios','/perfil']));

$post['/inscribir']=['ROLE_USER',[$taller,'inscribir']];
$post['/eliminar']=['ROLE_USER',[$taller,'eliminar']];
$post['/salir']=['ROLE_USER',static function(): void {
	session_regenerate_id(true);
	$_SESSION=[];
	redirect('/');
}];

return ['GET'=>$get,'POST'=>$post];
