<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Taller de Santa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark d-flex align-items-center" style="min-height: 100vh;">
    <div class="container" style="max-width: 400px;">
        <div class="card shadow border-0">
            <div class="card-header bg-danger text-white text-center py-3">
                <h4 class="mb-0"> Taller de Santa Claus</h4>
            </div>
            <div class="card-body p-4">
                <form action="../modelo/ModelosUser.php" method="POST">
                    <div class="mb-3">
                        <label class="form-label">Correo electrónico</label>
                        <input type="email" name="email" class="form-control" placeholder="santa@polonorte.com" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Contraseña</label>
                        <input type="password" name="pw" class="form-control" placeholder="123" required>
                    </div>
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-danger">Iniciar Sesión</button>
                        <a href="registro.php" class="btn btn-outline-success">Registrarse</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>