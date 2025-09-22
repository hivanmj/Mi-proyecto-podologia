<?php
session_start();

// Destruir todas las variables de sesión
$_SESSION = [];

// Destruir la sesión
session_destroy();

// header('Location: /views/auth/login.php');
header("Location: ../auth/login.php");
exit;
