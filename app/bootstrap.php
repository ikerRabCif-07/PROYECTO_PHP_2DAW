<?php
declare(strict_types=1);

use App\Repositories\CategoriaRepository;
use App\Repositories\TallerRepository;
use App\Repositories\UsuarioRepository;
use Core\App;
use Database\Connection;

$config = require dirname(__DIR__).'/config.php';
App::bind('config', $config);
$connection = new Connection($config);
App::bind(UsuarioRepository::class, new UsuarioRepository($connection));
App::bind(TallerRepository::class, new TallerRepository($connection));
App::bind(CategoriaRepository::class, new CategoriaRepository($connection));
