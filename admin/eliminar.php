<?php

require_once '../config/conexion.php';

// Verificar que se recibió un ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$id = intval($_GET['id']);

// Verificar que la suscripción existe antes de eliminar
$sql_check = "SELECT * FROM suscripciones WHERE id = ?";
$stmt_check = $conn->prepare($sql_check);
$stmt_check->bind_param("i", $id);
$stmt_check->execute();
$resultado = $stmt_check->get_result();

if ($resultado->num_rows == 0) {
    header('Location: index.php');
    exit;
}

$suscripcion = $resultado->fetch_assoc();
$stmt_check->close();

// Si se confirmó la eliminación
if (isset($_POST['confirmar'])) {
    $sql_delete = "DELETE FROM suscripciones WHERE id = ?";
    $stmt_delete = $conn->prepare($sql_delete);
    $stmt_delete->bind_param("i", $id);
    
    if ($stmt_delete->execute()) {
        $stmt_delete->close();
        $conn->close();
        // Redirigir con mensaje de éxito
        header('Location: index.php?mensaje=eliminado');
        exit;
    } else {
        $error = "Error al eliminar la suscripción";
    }
    $stmt_delete->close();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eliminar Suscripción</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            padding: 20px;
        }

        .container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        h1 {
            color: #721c24;
            margin-bottom: 20px;
            text-align: center;
        }

        .warning-box {
            background-color: #f8d7da;
            border-left: 4px solid #f44336;
            padding: 20px;
            margin-bottom: 30px;
            border-radius: 4px;
        }

        .warning-box p {
            color: #721c24;
            margin: 8px 0;
            line-height: 1.6;
        }

        .warning-box strong {
            font-weight: bold;
        }

        .info-card {
            background-color: #f9f9f9;
            border: 2px solid #ddd;
            padding: 20px;
            margin-bottom: 30px;
            border-radius: 8px;
        }

        .info-row {
            display: flex;
            margin-bottom: 12px;
            padding-bottom: 12px;
            border-bottom: 1px solid #eee;
        }

        .info-row:last-child {
            margin-bottom: 0;
            padding-bottom: 0;
            border-bottom: none;
        }

        .info-label {
            font-weight: bold;
            color: #666;
            width: 150px;
        }

        .info-value {
            color: #333;
            flex: 1;
        }

        .btn-group {
            display: flex;
            gap: 10px;
            margin-top: 30px;
        }

        .btn {
            flex: 1;
            padding: 12px 24px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            text-align: center;
            display: inline-block;
        }

        .btn-danger {
            background-color: #f44336;
            color: white;
        }

        .btn-danger:hover {
            background-color: #da190b;
        }

        .btn-secondary {
            background-color: #666;
            color: white;
        }

        .btn-secondary:hover {
            background-color: #555;
        }

        .error-message {
            background-color: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: center;
            font-weight: bold;
            border: 1px solid #f5c6cb;
        }

        .badge {
            padding: 4px 8px;
            border-radius: 3px;
            font-size: 0.85em;
            font-weight: bold;
        }

        .badge-activo {
            background-color: #4CAF50;
            color: white;
        }

        .badge-inactivo {
            background-color: #999;
            color: white;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🗑️ Eliminar Suscripción</h1>

        <?php if (isset($error)): ?>
            <div class="error-message"><?php echo $error; ?></div>
        <?php endif; ?>

        <div class="warning-box">
            <p><strong>⚠️ ADVERTENCIA:</strong></p>
            <p>Estás a punto de eliminar esta suscripción de forma permanente.</p>
            <p><strong>Esta acción no se puede deshacer.</strong></p>
        </div>

        <div class="info-card">
            <h3 style="margin-bottom: 15px; color: #333;">Datos de la suscripción:</h3>
            
            <div class="info-row">
                <span class="info-label">ID:</span>
                <span class="info-value"><?php echo $suscripcion['id']; ?></span>
            </div>

            <div class="info-row">
                <span class="info-label">Nombre:</span>
                <span class="info-value"><?php echo htmlspecialchars($suscripcion['nombre']); ?></span>
            </div>

            <div class="info-row">
                <span class="info-label">Email:</span>
                <span class="info-value"><?php echo htmlspecialchars($suscripcion['email']); ?></span>
            </div>

            <div class="info-row">
                <span class="info-label">Fecha suscripción:</span>
                <span class="info-value"><?php echo date('d/m/Y H:i', strtotime($suscripcion['fecha_suscripcion'])); ?></span>
            </div>

            <div class="info-row">
                <span class="info-label">Estado:</span>
                <span class="info-value">
                    <?php if($suscripcion['activo'] == 1): ?>
                        <span class="badge badge-activo">Activo</span>
                    <?php else: ?>
                        <span class="badge badge-inactivo">Inactivo</span>
                    <?php endif; ?>
                </span>
            </div>
        </div>

        <form method="POST" action="">
            <div class="btn-group">
                <button type="submit" name="confirmar" class="btn btn-danger">🗑️ Sí, Eliminar Definitivamente</button>
                <a href="index.php" class="btn btn-secondary">← No, Cancelar</a>
            </div>
        </form>
    </div>
</body>
</html>

<?php
$conn->close();
?>