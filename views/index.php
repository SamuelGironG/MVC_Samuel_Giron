<?php
require_once __DIR__ . '/header.php';
?>
<div class="container py-4">
    <div class=""> 
        <h2 class="text-center mb-4">Bienvenido a la Veterinaria</h2>
        <p class="text-center mb-4">Selecciona una opción</p>
    </div>
    <div class="container py-4 text-center" style="align-items: center;">
        <a class="btn btn-primary" href="index.php?modulo=usuario">Usuarios</a>
    </div>
    <div class="container py-4 text-center">
        <a class="btn btn-warning" href="index.php?modulo=mascota">Mascotas</a>
    </div>
</div>
<?php require_once __DIR__ . '/footer.php'; ?>