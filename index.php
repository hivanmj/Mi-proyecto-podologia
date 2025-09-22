<?php
session_start();

if (isset($_SESSION['usuario'])) {
    $tipo = $_SESSION['usuario']['tipo_usuario'];

    switch ($tipo) {
        case 'paciente':
            header('Location: views/paciente/panel.php');
            exit;
        case 'podologo':
            header('Location: views/podologo/panel.php');
            exit;
        case 'admin':
            header('Location: views/admin/gestionar_usuarios.php');
            exit;
        default:
            // Tipo no reconocido, cerrar sesiиоn por seguridad
            session_unset();
            session_destroy();
            header('Location: views/auth/login.php');
            exit;
    }
}

header('Location: views/auth/login.php');
exit;
