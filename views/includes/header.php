<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Sistema de Podología</title>
    <link rel="stylesheet" href="/public/css/login.css">
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>


<!-- Barra de navegación fija -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top shadow">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="/index.php">Podología Dra. Marisol Valladares Z.</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" 
            data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" 
            aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <?php if(isset($_SESSION['usuario'])): ?>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <?php if($_SESSION['usuario']['tipo_usuario'] === 'admin'): ?>
            <li class="nav-item"><a class="nav-link" href="../../views/admin/gestionar_usuarios.php">Panel Admin</a></li>
        <?php elseif($_SESSION['usuario']['tipo_usuario'] === 'paciente'): ?>
            <li class="nav-item"><a class="nav-link" href="../../views/paciente/panel.php">Mis Reservas</a></li>
        <?php elseif($_SESSION['usuario']['tipo_usuario'] === 'podologo'): ?>
            <li class="nav-item"><a class="nav-link" href="../../views/podologo/atenciones_realizadas.php">Atenciones Realizadas</a></li>
            <li class="nav-item"><a class="nav-link" href="../../views/podologo/inventario.php">Inventario</a></li>
        <?php endif; ?>
        <li class="nav-item"><a class="nav-link" href="../../controllers/auth/logout.php">Cerrar Sesión</a></li>
      </ul>
    </div>
    <?php endif; ?>
  </div>
</nav>

<!-- Contenedor principal -->
<div class="container mt-5 pt-4">
