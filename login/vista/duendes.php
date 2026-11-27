<?php
include_once('../modelo/Conexionbd.php');
$con = conection();
$sql = "SELECT d.*, n.nombre AS nombre_ninio, n.deseo 
        FROM duendes d 
        INNER JOIN lista_buenos_malos n ON d.Id_ninio = n.Id_ninio";
$query = mysqli_query($con, $sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Taller de Duendes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-success shadow-sm mb-4">
        <div class="container">
            <span class="navbar-brand mb-0 h1">Taller de Duendes</span>
            <div class="d-flex gap-2">
                <a href="dashboard.php" class="btn btn-light btn-sm fw-bold">Lista de Niños</a>
                <a href="renos.php" class="btn btn-info btn-sm fw-bold text-dark">Ver Renos</a>
                <a href="login.php" class="btn btn-outline-light btn-sm">Salir</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3>Duendes Trabajadores</h3>
            <a href="form_duende.php" class="btn btn-success">+ Agregar Duende</a>
        </div>

        <div class="table-responsive bg-white rounded shadow-sm">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Edad</th>
                        <th>Especialidad</th>
                        <th>Turno</th>
                        <th>Niño / Regalo Asignado</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($query)) { ?>
                    <tr>
                        <td><strong><?= $row['id_duende'] ?></strong></td>
                        <td><?= htmlspecialchars($row['nombre']) ?></td>
                        <td><?= $row['edad'] ?> años</td>
                        <td><?= htmlspecialchars($row['especialidad']) ?></td>
                        <td><span class="badge bg-secondary"><?= htmlspecialchars($row['turno']) ?></span></td>
                        <td><?= htmlspecialchars($row['nombre_ninio'] . ' (' . $row['deseo'] . ')') ?></td>
                        <td class="text-end">
                            <a href="form_duende.php?id=<?= $row['id_duende'] ?>" class="btn btn-sm btn-outline-primary">Editar</a>
                            <a href="../modelo/ModeloDuende.php?eliminar=<?= $row['id_duende'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Eliminar este duende?')">Eliminar</a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>