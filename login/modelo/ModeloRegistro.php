<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre   = $_POST['nombre'] ?? '';
    $apellido = $_POST['apellido'] ?? '';
    $correo   = $_POST['correo'] ?? '';
    $pw       = $_POST['contrasenia'] ?? '';
    $pw2      = $_POST['contrasenia2'] ?? '';

    if (empty($pw) || $pw !== $pw2) {
        echo "<script>alert('Las contraseñas están vacías o no coinciden'); window.history.back();</script>";
        exit();
    }
} else {
    header('Location: ../vista/registro.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Datos Ingresados</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5" style="max-width: 450px;">
        <div class="card shadow-sm border-success">
            <div class="card-header bg-success text-white text-center">
                <h5 class="mb-0"> ¡Datos Ingresados Correctamente!</h5>
            </div>
            <div class="card-body">
                <p class="text-muted text-center small">Tu solicitud fue procesada sin saturar la base de datos.</p>
                <ul class="list-group mb-3">
                    <li class="list-group-item"><strong>Nombre:</strong> <?= htmlspecialchars($nombre . ' ' . $apellido) ?></li>
                    <li class="list-group-item"><strong>Correo:</strong> <?= htmlspecialchars($correo) ?></li>
                </ul>
                <div class="d-grid">
                    <a href="../vista/login.php" class="btn btn-danger">Volver al Login</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>