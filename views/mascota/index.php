<?php
require_once __DIR__ . '/../header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Listado de mascotas</h1>
    <a href="index.php?modulo=mascota&action=crear_mas" class="btn btn-success">Nueva mascota</a>
</div>
<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th>Id de la mascota</th>
                    <th>Nombre</th>
                    <th>Tipo de mascota</th>
                    <th>Edad</th>
                    <th>Dueño</th>
                    <th class="text-center">Acciones</th>
                </tr>
            </thead>

            <tbody>
                <?php if (empty($mascotas)): ?>
                    <tr>
                        <td colspan="5" class="text-center py-4">No hay mascotas registrados.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($mascotas as $mas): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($mas['id_mascota']) ?></td>
                            <td><?php echo htmlspecialchars($mas['nombre_mascota']) ?></td>
                            <td><?php echo htmlspecialchars($mas['tipo_mascota']) ?></td>
                            <td><?php echo htmlspecialchars($mas['edad_mascota']) ?></td>
                            <td><?php echo htmlspecialchars($mas['id_usuario']) ?></td>
                            <td class="text-center">
                                <a class="btn btn-sm btn-warning" href="index.php?modulo=mascota&action=editar_mas&id_mascota=<?php echo urlencode($mas['id_mascota']); ?>">Editar</a>
                                <form method="POST" action="index.php?modulo=mascota&action=eliminar_mas" class="d-inline" onsubmit="return confirm('¿Seguro que desea eliminar este computador?');">
                                    <input type="hidden" name="id_mascota" value="<?php echo htmlspecialchars($mas['id_mascota']) ?>">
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