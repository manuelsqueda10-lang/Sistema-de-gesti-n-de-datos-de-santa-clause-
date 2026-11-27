<?php
include_once('../modelo/Conexionbd.php');
$con = conection();
$query = mysqli_query($con, "SELECT * FROM lista_buenos_malos");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Niños - Santa Claus</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-danger shadow-sm mb-4">
        <div class="container">
            <span class="navbar-brand mb-0 h1"> Panel de Santa Claus</span>
            <div class="d-flex gap-2">
                <a href="duendes.php" class="btn btn-warning btn-sm fw-bold"> Ver Duendes</a>
                <a href="renos.php" class="btn btn-info btn-sm fw-bold text-dark">Ver Renos</a>
                <a href="login.php" class="btn btn-outline-light btn-sm">Salir</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3>Lista de Niños Buenos y Malos</h3>
            <a href="form_nino.php" class="btn btn-success">+ Agregar Niño</a>
        </div>

        <div class="table-responsive bg-white rounded shadow-sm">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Apellido</th>
                        <th>Ciudad</th>
                        <th>Deseo / Regalo</th>
                        <th>Comportamiento</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($query)) { ?>
                    <tr>
                        <td><strong><?= $row['Id_ninio'] ?></strong></td>
                        <td><?= htmlspecialchars($row['nombre']) ?></td>
                        <td><?= htmlspecialchars($row['apellido']) ?></td>
                        <td><?= htmlspecialchars($row['ciudad']) ?></td>
                        <td><?= ($row['tipo_ninio'] == 2) ? 'Carbón' : '' . htmlspecialchars($row['deseo']) ?></td>
                        <td>
                            <?php if($row['tipo_ninio'] == 1): ?>
                                <span class="badge bg-success">Niño Bueno</span>
                            <?php else: ?>
                                <span class="badge bg-danger">Niño Malo</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end">
                            <a href="form_nino.php?id=<?= $row['Id_ninio'] ?>" class="btn btn-sm btn-outline-primary">Editar</a>
                            <a href="../modelo/ModeloNino.php?eliminar=<?= $row['Id_ninio'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Eliminar este registro?')">Eliminar</a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>