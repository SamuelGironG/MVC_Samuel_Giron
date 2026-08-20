<?php
require_once __DIR__.'/../header.php';

if (!isset($usuario) || !is_array($usuario)
    || !isset($usuario['id_usuario']) || $usuario['id_usuario'] === '')
{
    $volver = function_exists('url') ? url('usuario'): 'index.php';

    echo '<div class="alert alert-danger">';
    echo 'No se encontro el usuario que desea editar.';
    echo '</div>';

    echo '<a href="' . htmlspecialchars($volver) . '" class="btn btn-secondary">';
    echo 'Volver al listado';
    echo '</a>';

    require_once __DIR__.'/../footer.php';
    return;
}

$id_usuario = (string) $usuario['id_usuario'];

$correo = $_POST['correo'] ?? $usuario['correo'] ?? '';

$formaction = function_exists('url')
    ? url('usuario/editar/'. urlencode($id_usuario))
    : 'index.php?modulo=usuario&action=editar&id_usuario='.urlencode($id_usuario);
$cancelaction = function_exists('url')
    ? url('usuario')
    : 'index.php?modulo=';
?>

<div class="row justify-content-center">
    <div class="col-md-7 col-lg-6">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                Editar usuario
            </div>
            <div class="card-body">
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger">
                        <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>
                
                <form method="post" action="<?php echo htmlspecialchars($formaction); ?>">

                    <input type="hidden" name="id_usuario" value="<?php echo htmlspecialchars($usuario['id_usuario']); ?>">
                    
                    <div class="mb-3">
                        <label for="nombre_usuario" class="form-label">Nombres</label>
                        <input type="text" class="form-control" id="nombre_usuario" name="nombre_usuario" maxlength="100" required value="<?php echo htmlspecialchars($_POST['nombre_usuario'] ?? $usuario['nombre_usuario']); ?>">
                    </div>                  
                    <div class="mb-3">
                        <label for="correo" class="form-label">Correo</label>
                        <input type="email" class="form-control" id="correo" name="correo" maxlength="150" required value="<?php echo htmlspecialchars($correo); ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label for="contrasena" class="form-label">Contraseña</label>
                        <input type="password" class="form-control" id="contrasena" name="contrasena" minlength="6" placeholder="Dejar vacio para no cambiar">
                    </div>
                    <button type="submit" class="btn btn-primary">Editar</button>
                    <a href="<?php echo htmlspecialchars($cancelaction); ?>" class="btn btn-secondary">Cancelar</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../footer.php'; ?>