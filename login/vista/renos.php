<?php
include_once('../modelo/Conexionbd.php');
$con = conection();
$query = mysqli_query($con, "SELECT * FROM renos");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Renos de Santa Claus</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-primary shadow-sm mb-4">
        <div class="container">
            <span class="navbar-brand mb-0 h1">Establo Real de Santa</span>
            <div class="d-flex gap-2">
                <a href="dashboard.php" class="btn btn-light btn-sm fw-bold">Lista de Niños</a>
                <a href="duendes.php" class="btn btn-warning btn-sm fw-bold">Ver Duendes</a>
                <a href="login.php" class="btn btn-outline-light btn-sm">Salir</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="mb-3">
            <h3>Los 9 Renos Legendarios</h3>
            <p class="text-muted mb-0">Registro histórico inmutable (solo consulta).</p>
        </div>

        <div class="table-responsive bg-white rounded shadow-sm">
            <table class="table table-striped align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Edad (Siglos/Años)</th>
                        <th>Color de Pelaje</th>
                        <th>Velocidad Máxima</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($query)) { ?>
                    <tr>
                        <td><strong><?= $row['id_reno'] ?></strong></td>
                        <td><?= htmlspecialchars($row['nombre']) ?></td>
                        <td><?= $row['edad'] ?> años</td>
                        <td><?= htmlspecialchars($row['color']) ?></td>
                        <td><span class="badge bg-info text-dark"><?= $row['velocidad'] ?> km/h</span></td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>