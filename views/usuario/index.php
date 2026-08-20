<?php
require_once __DIR__ . '/../header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Listado de usuarios</h1>
    <div>
        <a href="index.php?modulo=usuario&action=crear" class="btn btn-success">Nuevo usuario</a>
    </div>
</div>

<?php if (isset($_GET['ok'])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        La accion de realizo de manera exitosa.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
    </div>
<?php endif; ?>
<?php if (isset($_GET['error'])): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        No se pudo realizar la accion previa.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
    </div>
<?php endif; ?>

<div class="card shadow-sm mb-5">
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Correo</th>
                    <th class="text-center">Acciones</th>
                </tr>
            </thead>

            <tbody>
                <?php if (empty($usuarios)): ?>
                    <tr>
                        <td colspan="5" class="text-center py-4">No hay usuarios registrados.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($usuarios as $usu): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($usu['id_usuario']) ?></td>
                            <td><?php echo htmlspecialchars($usu['nombre_usuario']) ?></td>
                            <td><?php echo htmlspecialchars($usu['correo']) ?></td>
                            <td class="text-center">
                                <a class="btn btn-sm btn-warning" href="index.php?modulo=usuario&action=editar&id_usuario=<?php echo urlencode($usu['id_usuario']); ?>">Editar</a>
                                <form method="POST" action="index.php?modulo=usuario&action=eliminar" class="d-inline" onsubmit="return confirm('¿Seguro que desea eliminar este usuario?');">
                                    <input type="hidden" name="id_usuario" value="<?php echo htmlspecialchars($usu['id_usuario']) ?>">
                                    <button type="submit" class="btn btn-sm btn-danger">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once __DIR__ . '/../footer.php'; ?>