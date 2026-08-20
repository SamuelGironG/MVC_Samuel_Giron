<?php
require_once __DIR__ . '/../header.php';
$mascota = $this->model->listar();
?>

<div class="row justify-content-center">
    <div class="col-md-7 col-lg-6">
        <div class="card shadow-sm">
            <div class="card-header bg-success text-white">
                Crear mascotas
            </div>
            <div class="card-body">
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger">
                        <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>
                <form method="POST" action="index.php?modulo=mascota&action=crear_mas">
                    <div class="mb-3">
                        <label for="tipo_mascota" class="form-label">Tipo de mascota</label>
                        <input type="text" class="form-control" id="tipo_mascota" name="tipo_mascota" maxlength="120" required value="<?php echo htmlspecialchars($_POST['tipo_mascota'] ?? ''); ?>">
                    </div>
                    <div class="mb-3">
                        <label for="nombre_mascota" class="form-label">Nombre de la mascota</label>
                        <input type="text" class="form-control" id="nombre_mascota" name="nombre_mascota" maxlength="100" required value="<?php echo htmlspecialchars($_POST['nombre_mascota'] ?? ''); ?>">
                    </div>
                    <div class="mb-3">
                        <label for="edad_mascota" class="form-label">edad de la mascota</label>
                        <input type="number" class="form-control" id="edad_mascota" name="edad_mascota" maxlength="40" required value="<?php echo htmlspecialchars($_POST['edad_mascota'] ?? ''); ?>">
                    </div>
                    <div class="mb-3">
                        <?php ?>
                        <label for="id_usuario" class="form-label">ID del dueño</label>
                        <select name="clase_arma" required>
                            <option value="">Sin clase asignada</option>
                            <?php foreach ($mascota as $mascota): ?>
                                <option value="<?= $mascota['id_usuario'] ?>"  ? 'selected' : '' ?>><?= htmlspecialchars($mascota['nombre_usuario']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <button type="submit" class="btn btn-success">Guardar</button>
                        <a href="index.php" class="btn btn-success">Cancelar</a>
                    </div>

                </form>
            </div>
        </div>

    </div>
</div>

<?php require_once __DIR__ . '/../footer.php' ?>