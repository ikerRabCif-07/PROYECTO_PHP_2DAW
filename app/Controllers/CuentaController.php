<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Entities\Usuario;
use App\Repositories\UsuarioRepository;
use Core\QueryException;
use App\Services\Imagen;

final class CuentaController
{
    public function __construct(private ?Usuario $user, private UsuarioRepository $usuarios) {}

    public function perfil(): void
    {
        if ($_SERVER['REQUEST_METHOD']==='GET') { view('perfil/perfil','Mi perfil'); return; }
        $id=$this->user->id;
        switch (input('accion')) {
            case 'avatar':
                $this->usuarios->cambiarAvatar($id, Imagen::guardar(true)); break;
            case 'clave':
                if (!password_verify(input('actual'),$this->user->clave)) invalid('Contraseña actual incorrecta.');
                validatePassword(input('password'),input('confirmacion'));
                $this->usuarios->cambiarClave($id, password_hash(input('password'), PASSWORD_DEFAULT));
                session_regenerate_id(true); break;
            default: invalid();
        }
        redirect('/perfil');
    }

    public function usuarios(): void
    {
        $roles=['ROLE_USER','ROLE_ADMIN'];
        if ($_SERVER['REQUEST_METHOD']==='GET') {
            $rol=input('rol');
            if ($rol!=='' && !in_array($rol,$roles,true)) invalid();
            $rows=$this->usuarios->listar($rol);
            view('usuarios/gestion','Gestión de usuarios',['rows'=>$rows]); return;
        }
        $id=input('id');
        if (!ctype_digit($id)) invalid();
        if (input('accion')==='rol' && in_array(input('rol'),$roles,true))
            $this->usuarios->cambiarRol((int)$id, input('rol'));
        elseif (input('accion')==='eliminar') {
            try {
                if (!$this->usuarios->eliminarSinActividad((int)$id)) invalid('El usuario tiene talleres o inscripciones.');
            }
            catch (QueryException $e) {
                if ($e->getCode()==1451) invalid('El usuario tiene talleres o inscripciones.');
                throw $e;
            }
        } else invalid();
        redirect('/usuarios');
    }
}
