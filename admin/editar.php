<?php

require_once '../config/conexion.php';

$mensaje = '';
$tipo_mensaje = '';

// Verificamos que se recibió un ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$id = intval($_GET['id']);

// Obtenemos los datos actuales de la suscripción
$sql = "SELECT * FROM suscripciones WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows == 0) {
    header('Location: index.php');
    exit;
}

$suscripcion = $resultado->fetch_assoc();
$stmt->close();

// Procesa el formulario cuando se envía
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = trim($_POST['nombre']);
    $email = trim($_POST['email']);
    $activo = isset($_POST['activo']) ? 1 : 0;
    
    // Valida que no estén vacíos
    if (empty($nombre) || empty($email)) {
        $mensaje = 'Por favor completa todos los campos';
        $tipo_mensaje = 'error';
    } else {
        // Verifica si el email ya existe en otro registro
        $sql_check = "SELECT id FROM suscripciones WHERE email = ? AND id != ?";
        $stmt_check = $conn->prepare($sql_check);
        $stmt_check->bind_param("si", $email, $id);
        $stmt_check->execute();
        $resultado_check = $stmt_check->get_result();
        
        if ($resultado_check->num_rows > 0) {
            $mensaje = 'Este email ya está registrado en otra suscripción';
            $tipo_mensaje = 'error';
        } else {
            // Actualiza la suscripción
            $sql_update = "UPDATE suscripciones SET nombre = ?, email = ?, activo = ? WHERE id = ?";
            $stmt_update = $conn->prepare($sql_update);
            $stmt_update->bind_param("ssii", $nombre, $email, $activo, $id);
            
            if ($stmt_update->execute()) {
                $mensaje = '¡Suscripción actualizada exitosamente!';
                $tipo_mensaje = 'exito';
                // Actualizar los datos mostrados
                $suscripcion['nombre'] = $nombre;
                $suscripcion['email'] = $email;
                $suscripcion['activo'] = $activo;
            } else {
                $mensaje = 'Error al actualizar la suscripción';
                $tipo_mensaje = 'error';
            }
            $stmt_update->close();
        }
        $stmt_check->close();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Suscripción</title>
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
            color: #2c1810;
            margin-bottom: 30px;
            text-align: center;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: bold;
        }

        input[type="text"],
        input[type="email"] {
            width: 100%;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
            transition: border-color 0.3s;
        }

        input[type="text"]:focus,
        input[type="email"]:focus {
            outline: none;
            border-color: #d4844a;
        }

        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        input[type="checkbox"] {
            width: 20px;
            height: 20px;
            cursor: pointer;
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

        .btn-primary {
            background-color: #4CAF50;
            color: white;
        }

        .btn-primary:hover {
            background-color: #45a049;
        }

        .btn-secondary {
            background-color: #666;
            color: white;
        }

        .btn-secondary:hover {
            background-color: #555;
        }

        .mensaje {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: center;
            font-weight: bold;
        }

        .mensaje-exito {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .mensaje-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .info-box {
            background-color: #e7f3ff;
            border-left: 4px solid #2196F3;
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 4px;
        }

        .info-box p {
            margin: 5px 0;
            color: #333;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>✏️ Editar Suscripción</h1>

        <?php if (!empty($mensaje)): ?>
            <div class="mensaje <?php echo $tipo_mensaje == 'exito' ? 'mensaje-exito' : 'mensaje-error'; ?>">
                <?php echo $mensaje; ?>
            </div>
        <?php endif; ?>

        <div class="info-box">
            <p><strong>ID:</strong> <?php echo $suscripcion['id']; ?></p>
            <p><strong>Fecha de suscripción:</strong> <?php echo date('d/m/Y H:i', strtotime($suscripcion['fecha_suscripcion'])); ?></p>
        </div>

        <form method="POST" action="">
            <div class="form-group">
                <label for="nombre">Nombre Completo:</label>
                <input type="text" id="nombre" name="nombre" value="<?php echo htmlspecialchars($suscripcion['nombre']); ?>" required>
            </div>

            <div class="form-group">
                <label for="email">Correo Electrónico:</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($suscripcion['email']); ?>" required>
            </div>

            <div class="form-group">
                <div class="checkbox-group">
                    <input type="checkbox" id="activo" name="activo" <?php echo $suscripcion['activo'] == 1 ? 'checked' : ''; ?>>
                    <label for="activo" style="margin-bottom: 0;">Suscripción activa</label>
                </div>
            </div>

            <div class="btn-group">
                <button type="submit" class="btn btn-primary">💾 Guardar Cambios</button>
                <a href="index.php" class="btn btn-secondary">← Cancelar</a>
            </div>
        </form>
    </div>
</body>
</html>

<?php
$conn->close();
?>