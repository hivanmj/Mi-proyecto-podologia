<?php
require_once '../../config/database.php'; // Conexión a la BD
session_start();

// Validar que exista sesión y que el usuario sea admin
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['tipo_usuario'] !== 'admin') {
    header('Location: ../../views/auth/login.php');
    exit;
}

// Detectar acción enviada desde el formulario o por GET
$action = $_GET['action'] ?? $_POST['action'] ?? null;

switch ($action) {

    // ======================
    // CREAR USUARIO
    // ======================
    case 'create':
        // Recoger datos del formulario
        $nombre      = $_POST['nombre'] ?? '';
        $apellido    = $_POST['apellido'] ?? '';
        $rut         = $_POST['rut'] ?? '';
        $telefono    = $_POST['telefono'] ?? '';
        $direccion   = $_POST['direccion'] ?? '';
        $email       = $_POST['email'] ?? '';
        // Se encripta la contraseña con password_hash
        $password    = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $tipo_usuario = $_POST['tipo_usuario'] ?? '';

        try {
            // Query preparada para insertar en tabla `users`
            $stmt = $pdo->prepare("INSERT INTO users 
                (nombre, apellido, rut, telefono, direccion, email, password, tipo_usuario)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$nombre, $apellido, $rut, $telefono, $direccion, $email, $password, $tipo_usuario]);

            $_SESSION['success'] = "Usuario creado correctamente.";
        } catch (PDOException $e) {
            $_SESSION['error'] = "Error al crear usuario: " . $e->getMessage();
        }

        // Redirigir siempre al listado
        header('Location: ../../views/admin/gestionar_usuarios.php');
        exit;

    // ======================
    // ACTUALIZAR USUARIO
    // ======================
    case 'update':
        $id = $_POST['id'] ?? null; // ID viene como campo oculto en el formulario
        if ($id) {
            // Recoger datos del formulario
            $nombre      = $_POST['nombre'] ?? '';
            $apellido    = $_POST['apellido'] ?? '';
            $rut         = $_POST['rut'] ?? '';
            $telefono    = $_POST['telefono'] ?? '';
            $direccion   = $_POST['direccion'] ?? '';
            $email       = $_POST['email'] ?? '';
            $tipo_usuario = $_POST['tipo_usuario'] ?? '';

            try {
                // Query preparada para actualizar los datos de un usuario
                $stmt = $pdo->prepare("UPDATE users 
                    SET nombre = ?, apellido = ?, rut = ?, telefono = ?, direccion = ?, email = ?, tipo_usuario = ?
                    WHERE id = ?");
                $stmt->execute([$nombre, $apellido, $rut, $telefono, $direccion, $email, $tipo_usuario, $id]);

                $_SESSION['success'] = "Usuario actualizado correctamente.";
            } catch (PDOException $e) {
                $_SESSION['error'] = "Error al actualizar usuario: " . $e->getMessage();
            }
        }
        header('Location: ../../views/admin/gestionar_usuarios.php');
        exit;

    // ======================
    // ELIMINAR USUARIO
    // ======================
    case 'delete':
        $id = $_GET['id'] ?? null;
        if ($id) {
            try {
                // Query preparada para borrar usuario
                $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
                $stmt->execute([$id]);

                $_SESSION['success'] = "Usuario eliminado correctamente.";
            } catch (PDOException $e) {
                $_SESSION['error'] = "Error al eliminar: " . $e->getMessage();
            }
        }
        header('Location: ../../views/admin/gestionar_usuarios.php');
        exit;

    // ======================
    // ACCIÓN NO VÁLIDA
    // ======================
    default:
        $_SESSION['error'] = "Acción no válida.";
        header('Location: ../../views/admin/gestionar_usuarios.php');
        exit;
}
