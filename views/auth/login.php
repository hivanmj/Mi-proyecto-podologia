<?php if (session_status() === PHP_SESSION_NONE) {
    session_start();
    include __DIR__ . '/../includes/header.php';
} ?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login - Sistema de Podología</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Estilo personalizado -->
    <link rel="stylesheet" href="../../public/css/login.css">
</head>
<body>

<div class="container">

    <div class="col-md-6 offset-md-3 login-card">
        <div class="text-center mb-4">
            <h3>Ingreso al Sistema</h3>
            <p class="text-muted">Sistema Web de Gestión Integral para Consultas de Podología con Evaluación del Servicio y Control de Pagos</p>
        </div>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
        <?php endif; ?>




        <form method="POST" action="../../controllers/AuthController.php">
            <div class="mb-3">
                <label for="email" class="form-label">Correo electrónico</label>
                <input type="email" name="email" class="form-control form-control-lg" required>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Contraseña</label>
                <input type="password" name="password" class="form-control form-control-lg" required>
            </div>

            <div class="d-grid">
                <button type="submit" name="login" class="btn btn-primary btn-lg">Iniciar Sesión</button>
            </div>
        </form>

    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
