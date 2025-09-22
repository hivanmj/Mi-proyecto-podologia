<?php
session_start();

// Destruir todas las variables de sesión
$_SESSION = [];

// Eliminar la cookie de sesión (si se usa)
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Destruir la sesión
session_destroy();

// Redirigir al login
header("Location: views/auth/login.php");
exit;
