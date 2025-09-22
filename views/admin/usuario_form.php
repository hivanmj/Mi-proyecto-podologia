<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['tipo_usuario'] !== 'admin') {
    header('Location: ../../views/auth/login.php');
    exit;
}
include __DIR__ . '/../includes/header.php';
require_once '../../config/database.php';

$modo_edicion = false;
$usuario = [
    'id' => '',
    'nombre' => '',
    'apellido' => '',
    'rut' => '',
    'telefono' => '',
    'direccion' => '',
    'email' => '',
    'tipo_usuario' => 'paciente'
];

// Si viene con ID => editar
if (isset($_GET['id'])) {
    $modo_edicion = true;
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$usuario) {
        $_SESSION['error'] = 'Usuario no encontrado.';
        header('Location: gestionar_usuarios.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?= $modo_edicion ? 'Editar' : 'Nuevo' ?> Usuario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="../../public/css/admin.css" />
</head>
<body>
<div class="container my-4">
    <h2><?= $modo_edicion ? 'Editar' : 'Crear' ?> Usuario</h2>

    <form action="../../controllers/admin/usuarios_controller.php" method="POST">
        <?php if ($modo_edicion): ?>
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id" value="<?= $usuario['id'] ?>">
        <?php else: ?>
            <input type="hidden" name="action" value="create">
        <?php endif; ?>

        <div class="row mb-3">
            <div class="col">
                <label for="nombre" class="form-label">Nombre</label>
                <input type="text" name="nombre" class="form-control" required value="<?= htmlspecialchars($usuario['nombre']) ?>">
            </div>
            <div class="col">
                <label for="apellido" class="form-label">Apellido</label>
                <input type="text" name="apellido" class="form-control" required value="<?= htmlspecialchars($usuario['apellido']) ?>">
            </div>
        </div>

        <div class="mb-3">
            <label for="rut" class="form-label">RUT</label>
            <input type="text" name="rut" class="form-control" required value="<?= htmlspecialchars($usuario['rut']) ?>">
        </div>

        <div class="row mb-3">
            <div class="col">
                <label for="telefono" class="form-label">Teléfono</label>
                <input type="text" name="telefono" class="form-control" value="<?= htmlspecialchars($usuario['telefono']) ?>">
            </div>
            <div class="col">
                <label for="direccion" class="form-label">Dirección</label>
                <input type="text" name="direccion" class="form-control" value="<?= htmlspecialchars($usuario['direccion']) ?>">
            </div>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Correo Electrónico</label>
            <input type="email" name="email" class="form-control" required value="<?= htmlspecialchars($usuario['email']) ?>">
        </div>

        <?php if (!$modo_edicion): ?>
            <div class="mb-3">
                <label for="password" class="form-label">Contraseña</label>
                <input type="password" name="password" class="form-control" required>
            </div>
        <?php endif; ?>

        <div class="mb-3">
            <label for="tipo_usuario" class="form-label">Tipo de Usuario</label>
            <select name="tipo_usuario" class="form-select" required>
                <option value="paciente" <?= $usuario['tipo_usuario'] == 'paciente' ? 'selected' : '' ?>>Paciente</option>
                <option value="podologo" <?= $usuario['tipo_usuario'] == 'podologo' ? 'selected' : '' ?>>Podólogo</option>
                <option value="admin" <?= $usuario['tipo_usuario'] == 'admin' ? 'selected' : '' ?>>Administrador</option>
            </select>
        </div>

        <button type="submit" class="btn btn-success"><?= $modo_edicion ? 'Actualizar' : 'Registrar' ?></button>
        <a href="gestionar_usuarios.php" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
