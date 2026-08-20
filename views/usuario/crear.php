<?php
require_once __DIR__ . '/../header.php';

?>

<div class="row justify-content-center">
    <div class="col-md-7 col-lg-6">
        <div class="card shadow-sm">
            <div class="card-header bg-success text-white">
                Crear usuario
            </div>
            <div class="card-body">
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger">
                        <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>
                <form method="POST" action="index.php?modulo=usuario&action=crear">
                    <div class="mb-3">
                        <label for="id_usuario" class="form-label">ID usuario</label>
                        <input type="number" class="form-control" id="id_usuario" name="id_usuario" min="1" required value="<?php echo htmlspecialchars($_POST['id_usuario'] ?? ''); ?>">
                    </div>
                    <div class="mb-3">
                        <label for="nombre_usuario" class="form-label">Nombres</label>
                        <input type="text" class="form-control" id="nombre_usuario" name="nombre_usuario" maxlength="100" required value="<?php echo htmlspecialchars($_POST['nombre_usuario'] ?? ''); ?>">
                    </div>
                    <div class="mb-3">
                        <label for="correo" class="form-label">Correo</label>
                        <input type="email" class="form-control" id="correo" name="correo" maxlength="150" required value="<?php echo htmlspecialchars($_POST['correo'] ?? ''); ?>">
                    </div>
                    <div class="mb-3">
                        <label for="contrasena" class="form-label">Contraseña</label>
                        <input type="password" class="form-control" id="contrasena" name="contrasena" minlength="8" required>
                    </div>
                    <div class="mb-3">
                        <button type="submit" class="btn btn-success">Guardar</button>
                        <a href="index.php?modulo=usuario" class="btn btn-success">Cancelar</a>
                    </div>

                </form>
            </div>
        </div>

    </div>
</div>

<?php require_once __DIR__ . '/../footer.php' ?>