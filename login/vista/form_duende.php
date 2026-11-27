<?php
include_once('../modelo/Conexionbd.php');
$con = conection();
$editando = false;
$duende = ['id_duende'=>'', 'nombre'=>'', 'edad'=>'', 'especialidad'=>'', 'turno'=>'Matutino', 'Id_ninio'=>''];

if (isset($_GET['id'])) {
    $editando = true;
    $id = (int)$_GET['id'];
    $res = mysqli_query($con, "SELECT * FROM duendes WHERE id_duende = $id");
    $duende = mysqli_fetch_assoc($res);
}

$ninios = mysqli_query($con, "SELECT Id_ninio, nombre, apellido, deseo FROM lista_buenos_malos");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $editando ? 'Editar Duende' : 'Agregar Duende' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5" style="max-width: 500px;">
        <div class="card shadow-sm">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><?= $editando ? 'Editar Duende #' . $duende['id_duende'] : 'Nuevo Duende' ?></h5>
            </div>
            <div class="card-body">
                <form action="../modelo/ModeloDuende.php" method="POST">
                    <input type="hidden" name="accion" value="<?= $editando ? 'editar' : 'agregar' ?>">
                    <input type="hidden" name="id_duende" value="<?= $duende['id_duende'] ?>">

                    <div class="mb-3">
                        <label class="form-label">Nombre del Duende</label>
                        <input type="text" name="nombre" class="form-control" value="<?= htmlspecialchars($duende['nombre']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Edad</label>
                        <input type="number" name="edad" class="form-control" value="<?= $duende['edad'] ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Especialidad</label>
                        <input type="text" name="especialidad" class="form-control" placeholder="Ej. Carpintería, Electrónica" value="<?= htmlspecialchars($duende['especialidad']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Turno</label>
                        <select name="turno" class="form-select">
                            <option value="Matutino" <?= $duende['turno'] == 'Matutino' ? 'selected' : '' ?>>Matutino</option>
                            <option value="Vespertino" <?= $duende['turno'] == 'Vespertino' ? 'selected' : '' ?>>Vespertino</option>
                            <option value="Nocturno" <?= $duende['turno'] == 'Nocturno' ? 'selected' : '' ?>>Nocturno</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Asignar a Niño (Regalo)</label>
                        <select name="Id_ninio" class="form-select" required>
                            <?php while($n = mysqli_fetch_assoc($ninios)) { ?>
                                <option value="<?= $n['Id_ninio'] ?>" <?= $duende['Id_ninio'] == $n['Id_ninio'] ? 'selected' : '' ?>>
                                    #<?= $n['Id_ninio'] ?> - <?= htmlspecialchars($n['nombre'] . ' ' . $n['apellido'] . ' (' . $n['deseo'] . ')') ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success">Guardar</button>
                        <a href="duendes.php" class="btn btn-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>