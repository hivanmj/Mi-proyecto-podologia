<?php
session_start();

// ===========================
// SEGURIDAD: Validar sesión
// ===========================
// Solo permite acceso a usuarios logueados con rol = "podologo"

if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['tipo_usuario'] !== 'podologo') {
    header('Location: ../../views/auth/login.php');
    exit;
}
include __DIR__ . '/../includes/header.php';
require_once '../../config/database.php';

// Guardar ID del podólogo logueado
$podologo_id = $_SESSION['usuario']['id'];

// ===========================
// AGREGAR DISPONIBILIDAD
// ===========================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['agregar_disponibilidad'])) {
    $fecha = $_POST['fecha'] ?? '';
    $hora_inicio = $_POST['hora_inicio'] ?? '';
    $hora_fin = $_POST['hora_fin'] ?? '';

    if ($fecha && $hora_inicio && $hora_fin) {
        $stmt = $pdo->prepare("INSERT INTO disponibilidades (podologo_id, fecha, hora_inicio, hora_fin) VALUES (?, ?, ?, ?)");
        $stmt->execute([$podologo_id, $fecha, $hora_inicio, $hora_fin]);
        $_SESSION['success'] = "Disponibilidad agregada con éxito.";
        header("Location: panel.php");
        exit;
    } else {
        $_SESSION['error'] = "Debe completar todos los campos.";
    }
}

// ===========================
// CONSULTAR RESERVAS ACTIVAS
// ===========================
// Busca reservas asociadas al podólogo que no estén canceladas ni realizadas
$query = "SELECT r.id, u.nombre AS paciente_nombre, u.apellido AS paciente_apellido, d.fecha, d.hora_inicio AS hora, r.tratamiento, r.estado
          FROM reservas r
          INNER JOIN users u ON r.paciente_id = u.id
          INNER JOIN disponibilidades d ON r.disponibilidad_id = d.id
          WHERE d.podologo_id = :podologo_id AND r.estado NOT IN ('cancelada', 'realizada')
          ORDER BY d.fecha, d.hora_inicio";
$stmt = $pdo->prepare($query);
$stmt->execute(['podologo_id' => $podologo_id]);
$reservas = $stmt->fetchAll(PDO::FETCH_ASSOC);

// ===========================
// CONSULTAR DISPONIBILIDADES
// ===========================
// Obtiene disponibilidades libres (sin reservas realizadas)
$stmt_disp = $pdo->prepare("
    SELECT d.*
    FROM disponibilidades d
    LEFT JOIN reservas r ON d.id = r.disponibilidad_id AND r.estado = 'realizada'
    WHERE d.podologo_id = ? AND r.id IS NULL
    ORDER BY d.fecha, d.hora_inicio
");
$stmt_disp->execute([$podologo_id]);
$disponibilidades = $stmt_disp->fetchAll(PDO::FETCH_ASSOC);

// ===========================
// ESTADÍSTICAS RESUMEN
// ===========================

// Total pacientes atendidos en el mes actual
$stmt = $pdo->prepare("SELECT COUNT(DISTINCT r.paciente_id)
    FROM reservas r
    JOIN disponibilidades d ON r.disponibilidad_id = d.id
    WHERE d.podologo_id = :id AND r.estado = 'realizada'
    AND MONTH(d.fecha) = MONTH(CURDATE()) AND YEAR(d.fecha) = YEAR(CURDATE())");
$stmt->execute(['id' => $podologo_id]);
$total_pacientes_mes = $stmt->fetchColumn();

// Total imágenes subidas
$stmt = $pdo->prepare("SELECT COUNT(*) FROM imagenes_podologia WHERE podologo_id = :id");
$stmt->execute(['id' => $podologo_id]);
$total_imagenes_subidas = $stmt->fetchColumn();

// Total informes (PDF) generados
$stmt = $pdo->prepare("SELECT COUNT(*) FROM informes_podologia WHERE podologo_id = :id");
$stmt->execute(['id' => $podologo_id]);
$total_pdfs_generados = $stmt->fetchColumn();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <title>Panel Podólogo</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
    <link rel="stylesheet" href="../../public/css/global.css" />
</head>
<body>

<?php include '../../views/includes/navbar.php'; ?>



<div class="container my-4">
    
    <!-- Bienvenida -->
    <h2>Bienvenido, Dr(a). <?= htmlspecialchars($_SESSION['usuario']['nombre']) ?></h2>
    <p class="text-muted">Panel de gestión de reservas y pacientes</p>
    
    <!-- Mensajes flash -->
    <?php if (!empty($_SESSION['success'])): ?>
        <div class="alert alert-success"><?= htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?></div>
    <?php endif; ?>
    <?php if (!empty($_SESSION['error'])): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?></div>
    <?php endif; ?>

    <!-- Dashboard con KPIs -->
    <div class="row text-center mb-4">
        <div class="col-md-4">
            <a href="pacientes_atendidos.php" class="text-decoration-none text-dark">
                <div class="card p-3 h-100">
                    <i class="bi bi-people-fill fs-1 text-primary"></i>
                    <h5 class="mt-2">Pacientes Atendidos</h5>
                    <p class="text-muted"><?= $total_pacientes_mes ?> este mes</p>
                </div>
            </a>
        </div>
        <!-- Imágenes -->
        <div class="col-md-4">
            <a href="ver_imagenes.php" class="text-decoration-none text-dark">
                <div class="card p-3 h-100">
                    <i class="bi bi-camera fs-1 text-warning"></i>
                    <h5 class="mt-2">Imágenes Subidas</h5>
                    <p class="text-muted"><?= $total_imagenes_subidas ?> registros</p>
                </div>
            </a>
        </div>
        <!-- Informes -->
        <div class="col-md-4">
            <a href="ver_informes.php" class="text-decoration-none text-dark">
                <div class="card p-3 h-100">
                    <i class="bi bi-file-earmark-pdf fs-1 text-danger"></i>
                    <h5 class="mt-2">PDF Generados</h5>
                    <p class="text-muted"><?= $total_pdfs_generados ?> reportes</p>
                </div>
            </a>
        </div>
    </div>
    
    <!-- Link a estadísticas financieras -->
    <div class="col-md-4">
        <a href="estadisticas_pagos.php" class="text-decoration-none text-dark">
            <div class="card p-3 h-100">
                <i class="bi bi-cash-stack fs-1 text-success"></i>
                <h5 class="mt-2">Estadísticas de Pagos</h5>
                <p class="text-muted">Ver reportes financieros</p>
            </div>
        </a>
    </div>


    <!-- Agregar Disponibilidad -->
    <h3>Agregar Disponibilidad</h3>
    <form method="POST" class="row g-3 mb-4">
        <input type="hidden" name="agregar_disponibilidad" value="1">
        <div class="col-md-4">
            <label for="fecha" class="form-label">Fecha</label>
            <input type="date" class="form-control" name="fecha" id="fecha" required min="<?= date('Y-m-d') ?>">
        </div>
        <div class="col-md-4">
            <label for="hora_inicio" class="form-label">Hora Inicio</label>
            <input type="time" class="form-control" name="hora_inicio" id="hora_inicio" required>
        </div>
        <div class="col-md-4">
            <label for="hora_fin" class="form-label">Hora Fin</label>
            <input type="time" class="form-control" name="hora_fin" id="hora_fin" required>
        </div>
        <div class="col-12">
            <button type="submit" class="btn btn-primary">Agregar</button>
        </div>
    </form>

    <!-- Tabla Disponibilidades -->
    <h3>Mis Disponibilidades</h3>
    <?php if (empty($disponibilidades)): ?>
        <p>No has agregado disponibilidades aún o todas ya han sido utilizadas.</p>
    <?php else: ?>
        <table class="table table-bordered mb-4">
            <thead><tr><th>Fecha</th><th>Inicio</th><th>Fin</th><th>Acción</th></tr></thead>
            <tbody>
                <?php foreach ($disponibilidades as $disp): ?>
                    <tr>
                        <td><?= htmlspecialchars(date("d/m/Y", strtotime($disp['fecha']))) ?></td>
                        <td><?= htmlspecialchars($disp['hora_inicio']) ?></td>
                        <td><?= htmlspecialchars($disp['hora_fin']) ?></td>
                        <td>
                            <a href="../../controllers/podologo/disponibilidades_controller.php?action=delete&id=<?= $disp['id'] ?>"
                               class="btn btn-sm btn-danger"
                               onclick="return confirm('¿Eliminar disponibilidad?')">Eliminar</a>
                              <a href="editar_disponibilidad.php?id=<?= $disp['id'] ?>" class="btn btn-sm btn-primary">Editar</a>
 
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <!-- Tabla Reservas -->
    <h3>Reservas Asignadas</h3>
    <?php if (empty($reservas)): ?>
        <div class="alert alert-info">No tienes reservas asignadas.</div>
    <?php else: ?>
        <table class="table table-striped align-middle">
            <thead class="table-primary"><tr>
                <th>Paciente</th><th>Fecha</th><th>Hora</th><th>Tratamiento</th><th>Acciones</th>
            </tr></thead>
            <tbody>
                <?php foreach ($reservas as $reserva): ?>
                    <?php
                        $stmtPago = $pdo->prepare("SELECT * FROM pagos WHERE reserva_id = ?");
                        $stmtPago->execute([$reserva['id']]);
                        $pago = $stmtPago->fetch(PDO::FETCH_ASSOC);
                    ?>
                    <tr>
                        <td><?= htmlspecialchars($reserva['paciente_nombre'] . ' ' . $reserva['paciente_apellido']) ?></td>
                        <td><?= htmlspecialchars(date("d/m/Y", strtotime($reserva['fecha']))) ?></td>
                        <td><?= htmlspecialchars(substr($reserva['hora'], 0, 5)) ?></td>
                        <td><?= htmlspecialchars($reserva['tratamiento']) ?></td>
                        <td>
                            <a href="ver_reserva.php?id=<?= $reserva['id'] ?>" class="btn btn-sm btn-info">Ver</a>
                            <!-- <a href="ver_pago.php?reserva_id=<?= $reserva['id'] ?>" class="btn btn-sm btn-warning">Pago</a> -->
                            <a href="generar_reporte.php?id=<?= $reserva['id'] ?>" class="btn btn-sm btn-danger" target="_blank">PDF</a>
<!--                             <form action="../../controllers/ReservaController.php" method="POST" class="d-inline">
                                <input type="hidden" name="accion" value="marcar_realizada">
                                <input type="hidden" name="reserva_id" value="<?= $reserva['id'] ?>">
                                <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('¿Confirmar que esta reserva fue realizada?');">Realizada</button>
                            </form> -->





                            
                            <form action="agregar_recomendaciones.php" method="GET" class="d-inline">
                                <input type="hidden" name="reserva_id" value="<?= $reserva['id'] ?>">
                                <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('¿Confirmar que esta reserva fue realizada y desea agregar recomendaciones?');">Realizada</button>
                            </form>


                            <?php if ($pago): ?>
                                <a href="ver_pago.php?reserva_id=<?= $reserva['id'] ?>" class="btn btn-sm btn-warning">Ver Pago</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
    
    <!-- Link a estadísticas de satisfacción -->
    <a href="estadisticas.php" class="btn btn-outline-primary mt-3">Ver estadísticas de satisfacción</a>

</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
