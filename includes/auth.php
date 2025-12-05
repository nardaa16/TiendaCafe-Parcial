<?php
// Verificar si el usuario está logueado
function requireLogin() {
    if (!isset($_SESSION['usuario_id'])) {
        header('Location: ../login.php');
        exit();
    }
}

// Verificar si el usuario es administrador
function requireAdmin() {
    requireLogin();
    if ($_SESSION['rol'] !== 'admin') {
        header('Location: ../index.php');
        exit();
    }
}
?>
