<?php
session_start();

// Destruir todas las variables de sesión
$_SESSION = [];

// Destruir la sesión
session_destroy();

// Redirigir al login (ajusta la ruta según tu proyecto)
header('Location: ../views/auth/login.php');

exit;
