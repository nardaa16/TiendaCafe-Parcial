<?php

require_once 'config/conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = trim($_POST['nombre']);
    $email = trim($_POST['email']);
    
    // Valida que no estén vacíos
    if (empty($nombre) || empty($email)) {
        header('Location: index.php?error=campos_vacios');
        exit;
    }
    
    // Verifica si el email ya existe
    $sql_check = "SELECT id FROM suscripciones WHERE email = ?";
    $stmt_check = $conn->prepare($sql_check);
    $stmt_check->bind_param("s", $email);
    $stmt_check->execute();
    $resultado_check = $stmt_check->get_result();
    
    if ($resultado_check->num_rows > 0) {
        $stmt_check->close();
        $conn->close();
        header('Location: index.php?error=email_existente');
        exit;
    }
    
    // Inserta la nueva suscripción
    $sql = "INSERT INTO suscripciones (nombre, email) VALUES (?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $nombre, $email);
    
    if ($stmt->execute()) {
        $stmt->close();
        $conn->close();
        header('Location: admin/index.php?exito=1');
        exit;
    } else {
        $stmt->close();
        $conn->close();
        header('Location: index.php?error=bd');
        exit;
    }
} else {
    header('Location: index.php');
    exit;
}
?>