<?php
require_once '../../config/database.php';
session_start();

include __DIR__ . '/../includes/header.php';
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['tipo_usuario'] !== 'podologo') {
    header('Location: ../../views/auth/login.php');
    exit;
}

if (!isset($_GET['id'])) {
    echo "ID de producto no proporcionado.";
    exit;
}

$id = $_GET['id'];

// Obtener datos actuales
$stmt = $pdo->prepare("SELECT * FROM inventario WHERE id = :id");
$stmt->execute(['id' => $id]);
$producto = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$producto) {
    echo "Producto no encontrado.";
    exit;
}

// Actualizar producto
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("
        UPDATE inventario SET
            nombre = :nombre,
            descripcion = :descripcion,
            marca = :marca,
            cantidad_actual = :cantidad_actual,
            unidad_medida = :unidad_medida,
            precio_unitario = :precio_unitario,
            fecha_ingreso = :fecha_ingreso,
            fecha_vencimiento = :fecha_vencimiento
        WHERE id = :id
    ");
    $stmt->execute([
        'nombre' => $_POST['nombre'],
        'descripcion' => $_POST['descripcion'],
        'marca' => $_POST['marca'],
        'cantidad_actual' => $_POST['cantidad_actual'],
        'unidad_medida' => $_POST['unidad_medida'],
        'precio_unitario' => $_POST['precio_unitario'],
        'fecha_ingreso' => $_POST['fecha_ingreso'],
        'fecha_vencimiento' => $_POST['fecha_vencimiento'],
        'id' => $id
    ]);

    header('Location: inventario.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Producto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h3>Editar Producto</h3>
    <form method="POST" class="row g-3 border p-4 rounded shadow">

        <div class="col-md-4">
            <label>Nombre</label>
            <input type="text" name="nombre" value="<?= htmlspecialchars($producto['nombre']) ?>" class="form-control" required>
        </div>

        <div class="col-md-4">
            <label>Marca</label>
            <input type="text" name="marca" value="<?= htmlspecialchars($producto['marca']) ?>" class="form-control">
        </div>

        <div class="col-md-4">
            <label>Unidad de medida</label>
            <input type="text" name="unidad_medida" value="<?= htmlspecialchars($producto['unidad_medida']) ?>" class="form-control">
        </div>

        <div class="col-md-6">
            <label>Cantidad</label>
            <input type="number" name="cantidad_actual" value="<?= htmlspecialchars($producto['cantidad_actual']) ?>" class="form-control" required>
        </div>

        <div class="col-md-6">
            <label>Precio unitario</label>
            <input type="number" step="0.01" name="precio_unitario" value="<?= htmlspecialchars($producto['precio_unitario']) ?>" class="form-control">
        </div>

        <div class="col-md-6">
            <label>Fecha de ingreso</label>
            <input type="date" name="fecha_ingreso" value="<?= $producto['fecha_ingreso'] ?>" class="form-control" required>
        </div>

        <div class="col-md-6">
            <label>Fecha de vencimiento</label>
            <input type="date" name="fecha_vencimiento" value="<?= $producto['fecha_vencimiento'] ?>" class="form-control">
        </div>

        <div class="col-12">
            <label>Descripción</label>
            <textarea name="descripcion" class="form-control"><?= htmlspecialchars($producto['descripcion']) ?></textarea>
        </div>

        <div class="col-12">
            <button type="submit" class="btn btn-primary">Guardar cambios</button>
            <a href="inventario.php" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
