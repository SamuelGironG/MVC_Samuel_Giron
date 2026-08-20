<?php
require_once __DIR__.'/../header.php';

if (!isset($mascota) || !is_array($mascota)
    || !isset($mascota['id_mascota']) || $mascota['id_mascota'] === '')
{
    $volver = function_exists('url') ? url('mascota'): 'index.php?modulo=';

    echo '<div class="alert alert-danger">';
    echo 'No se encontro la mascota que desea editar.';
    echo '</div>';

    echo '<a href="' . htmlspecialchars($volver) . '" class="btn btn-secondary">';
    echo 'Volver al listado';
    echo '</a>';

    require_once __DIR__.'/../footer.php';
    return;
}

$id_mascota = (string) $mascota['id_mascota'];

$id_usuario = $_POST['id_usuario'] ?? $mascota['id_usuario'] ?? '';

$formaction = function_exists('url')
    ? url('usuario/editar/'. urlencode($id_mascota))
    : 'index.php?modulo=mascota&action=editar_mas&id_mascota='.urlencode($id_mascota);
$cancelaction = function_exists('url')
    ? url('mascota')
    : 'index.php?modulo=';
?>

<div class="row justify-content-center">
    <div class="col-md-7 col-lg-6">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                Editar mascota
            </div>
            <div class="card-body">
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger">
                        <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>
                
                <form method="post" action="<?php echo htmlspecialchars($formaction); ?>">

                    <input type="hidden" name="id_mascota" value="<?php echo htmlspecialchars($mascota['id_mascota']); ?>">
                    
                    <div class="mb-3">
                        <label for="tipo_mascota" class="form-label">Tipo de mascota</label>
                        <input type="text" class="form-control" id="tipo_mascota" name="tipo_mascota" maxlength="100" required value="<?php echo htmlspecialchars($_POST['tipo_mascota'] ?? $mascota['tipo_mascota']); ?>">
                    </div>                  
                    <div class="mb-3">
                        <label for="nombre_mascota" class="form-label">Nombre de la mascota</label>
                        <input type="text" class="form-control" id="nombre_mascota" name="nombre_mascota" maxlength="150" required value="<?php echo htmlspecialchars($_POST['nombre_mascota'] ?? $mascota['nombre_mascota']); ?>">
                    </div>    
                    <div class="mb-3">
                        <label for="edad_mascota" class="form-label">Edad de la mascota</label>
                        <input type="number" class="form-control" id="edad_mascota" name="edad_mascota" min="1" required value="<?php echo htmlspecialchars($_POST['edad_mascota'] ?? $mascota['edad_mascota']); ?>">
                    </div>         
                    <div class="mb-3">
                        <label for="id_usuario" class="form-label">Id del dueño</label>
                        <input type="number" class="form-control" id="id_usuario" name="id_usuario" min="1" value="<?php echo htmlspecialchars($_POST['id_usuario'] ?? $mascota['id_usuario']); ?>">
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Editar</button>
                    <a href="<?php echo htmlspecialchars($cancelaction); ?>" class="btn btn-secondary">Cancelar</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../footer.php'; ?>