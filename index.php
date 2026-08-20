<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/models/usuario.php';
require_once __DIR__ . '/controllers/UsuarioController.php';
require_once __DIR__ . '/models/mascota.php';
require_once __DIR__ . '/controllers/MascotaController.php';

$database = new Database();
$pdo = $database->conectar();

$usuariomodel = new Usuario($pdo);
$usuariocontroller = new UsuarioController($usuariomodel);

$mascotamodel = new mascota($pdo);
$mascotacontroller = new MascotaController($mascotamodel);


$action = $_GET['action'] ?? 'index';
$modulo = $_GET['modulo'] ?? 'index';

switch ($modulo) {
    case 'usuario':
        if ($action === 'crear') {
            $usuariocontroller->crear();
            break;
        } elseif ($action === 'editar'){
            $usuariocontroller->editar();
            break;
        } elseif ($action === 'eliminar'){
            $usuariocontroller->eliminar();
            break;
        } else {
            $usuariocontroller->index();
            break;
        }
    case 'mascota':
        if ($action === 'crear_mas') {
            $mascotacontroller->crear();
            break;
        } elseif ($action === 'editar_mas'){
            $mascotacontroller->editar();
            break;
        } elseif ($action === 'eliminar_mas'){
            $mascotacontroller->eliminar();
            break;
        } else {
            $mascotacontroller->index();
            break;
        }
    default:
        require __DIR__ . '/views/index.php';
        break;
}
?>