<?php
session_start();

if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['tipo_usuario'] !== 'podologo') {
    header('Location: ../../views/auth/login.php');
    exit;
}

require_once '../../config/database.php';
include __DIR__ . '/../includes/header.php';

// Lógica para agregar producto
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['agregar'])) {
    $stmt = $pdo->prepare("
        INSERT INTO inventario 
        (nombre, descripcion, marca, cantidad_actual, unidad_medida, precio_unitario, fecha_ingreso, fecha_vencimiento) 
        VALUES 
        (:nombre, :descripcion, :marca, :cantidad_actual, :unidad_medida, :precio_unitario, :fecha_ingreso, :fecha_vencimiento)
    ");
    $stmt->execute([
        'nombre' => $_POST['nombre'],
        'descripcion' => $_POST['descripcion'],
        'marca' => $_POST['marca'],
        'cantidad_actual' => $_POST['cantidad_actual'],
        'unidad_medida' => $_POST['unidad_medida'],
        'precio_unitario' => $_POST['precio_unitario'],
        'fecha_ingreso' => $_POST['fecha_ingreso'],
        'fecha_vencimiento' => $_POST['fecha_vencimiento']
    ]);
}

// Obtener productos
$productos = $pdo->query("SELECT * FROM inventario ORDER BY fecha_ingreso DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Inventario de Productos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../public/css/admin.css" />
</head>
<body>

<?php include '../../views/includes/navbar.php'; ?>

<div class="container mt-5">
    <h2 class="mb-4">Inventario de Productos Podológicos</h2>
    <a href="panel.php" class="btn btn-sn btn-primary mb-3"><i class="bi bi-arrow-left"></i> Volver Panel Principal</a>
    <!-- Formulario de ingreso -->
    <form method="POST" class="row g-3 border p-4 rounded shadow mb-5">
        <h4>Agregar nuevo producto</h4>

        <div class="col-md-4">
            <label>Nombre del producto</label>
            <input type="text" name="nombre" class="form-control" required>
        </div>

        <div class="col-md-4">
            <label>Marca</label>
            <input type="text" name="marca" class="form-control">
        </div>

        <div class="col-md-4">
            <label>Unidad de medida</label>
            <input type="text" name="unidad_medida" class="form-control" placeholder="ml, unidades, g" required>
        </div>

        <div class="col-md-6">
            <label>Cantidad actual</label>
            <input type="number" name="cantidad_actual" class="form-control" required>
        </div>

        <div class="col-md-6">
            <label>Precio unitario</label>
            <input type="number" step="0.01" name="precio_unitario" class="form-control">
        </div>

        <div class="col-md-6">
            <label>Fecha de ingreso</label>
            <input type="date" name="fecha_ingreso" class="form-control" required>
        </div>

        <div class="col-md-6">
            <label>Fecha de vencimiento</label>
            <input type="date" name="fecha_vencimiento" class="form-control">
        </div>

        <div class="col-12">
            <label>Descripción</label>
            <textarea name="descripcion" class="form-control"></textarea>
        </div>

        <div class="col-12">
            <button type="submit" name="agregar" class="btn btn-success">Agregar Producto</button>
        </div>
    </form>

    <!-- Tabla de productos -->
    <table class="table table-bordered table-hover">
        <thead class="table-light">
            <tr>
                <th>Nombre</th>
                <th>Marca</th>
                <th>Cantidad</th>
                <th>Unidad</th>
                <th>Precio</th>
                <th>Ingreso</th>
                <th>Vencimiento</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($productos as $producto): ?>
                <tr>
                    <td><?= htmlspecialchars($producto['nombre']) ?></td>
                    <td><?= htmlspecialchars($producto['marca']) ?></td>
                    <td><?= htmlspecialchars($producto['cantidad_actual']) ?></td>
                    <td><?= htmlspecialchars($producto['unidad_medida']) ?></td>
                    <td>$<?= number_format($producto['precio_unitario'], 0, ',', '.') ?></td>
                    <td><?= htmlspecialchars(date("d/m/Y", strtotime($producto['fecha_ingreso']))) ?></td>
                    <td><?= htmlspecialchars(date("d/m/Y", strtotime($producto['fecha_vencimiento']))) ?></td>
                    <td>
                        <!-- Aquí luego irán botones de editar/eliminar -->
                        <a href="editar_producto.php?id=<?= $producto['id'] ?>" class="btn btn-sm btn-warning">Editar</a>
                        <a href="eliminar_producto.php?id=<?= $producto['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Seguro que deseas eliminar este producto?')">Eliminar</a>
                    </td>
                </tr>
            <?php endforeach ?>
        </tbody>
    </table>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
