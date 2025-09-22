<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['tipo_usuario'] !== 'podologo') {
    header('Location: ../../views/auth/login.php');
    exit;
}

require_once '../../config/database.php';

$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $stock = (int)$_POST['stock'];
    $unidad = $_POST['unidad'];
    $precio = (float)$_POST['precio'];

    $stmt = $pdo->prepare("INSERT INTO inventario (nombre, descripcion, stock, unidad_medida, precio_unitario) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$nombre, $descripcion, $stock, $unidad, $precio]);

    $mensaje = 'Producto agregado correctamente.';
    header('Location: inventario.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Producto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include '../../views/includes/navbar.php'; ?>

<div class="container mt-4">
    <h2>Agregar Producto al Inventario</h2>

    <?php if ($mensaje): ?>
        <div class="alert alert-success"><?= $mensaje ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre del Producto</label>
            <input type="text" name="nombre" id="nombre" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="descripcion" class="form-label">Descripción</label>
            <textarea name="descripcion" id="descripcion" class="form-control" rows="3"></textarea>
        </div>

        <div class="mb-3">
            <label for="stock" class="form-label">Cantidad en Stock</label>
            <input type="number" name="stock" id="stock" class="form-control" required min="0">
        </div>

        <div class="mb-3">
            <label for="unidad" class="form-label">Unidad de Medida</label>
            <input type="text" name="unidad" id="unidad" class="form-control" placeholder="Ej: unidades, frascos, cajas" required>
        </div>

        <div class="mb-3">
            <label for="precio" class="form-label">Precio Unitario</label>
            <input type="number" name="precio" id="precio" class="form-control" step="0.01" required min="0">
        </div>

        <button type="submit" class="btn btn-success">Agregar</button>
        <a href="inventario.php" class="btn btn-secondary">Volver</a>
    </form>
</div>
</body>
</html>
