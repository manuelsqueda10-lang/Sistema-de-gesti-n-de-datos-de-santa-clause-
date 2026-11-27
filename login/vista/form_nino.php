<?php
include_once('../modelo/Conexionbd.php');
$con = conection();
$editando = false;
$ninio = ['Id_ninio'=>'', 'nombre'=>'', 'apellido'=>'', 'ciudad'=>'', 'deseo'=>'', 'tipo_ninio'=>1];

if (isset($_GET['id'])) {
    $editando = true;
    $id = (int)$_GET['id'];
    $res = mysqli_query($con, "SELECT * FROM lista_buenos_malos WHERE Id_ninio = $id");
    $ninio = mysqli_fetch_assoc($res);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $editando ? 'Editar Niño' : 'Agregar Niño' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5" style="max-width: 500px;">
        <div class="card shadow-sm">
            <div class="card-header bg-danger text-white">
                <h5 class="mb-0"><?= $editando ? 'Editar Niño #' . $ninio['Id_ninio'] : 'Registrar Nuevo Niño' ?></h5>
            </div>
            <div class="card-body">
                <form action="../modelo/ModeloNino.php" method="POST">
                    <input type="hidden" name="accion" value="<?= $editando ? 'editar' : 'agregar' ?>">
                    <input type="hidden" name="Id_ninio" value="<?= $ninio['Id_ninio'] ?>">

                    <div class="mb-3">
                        <label class="form-label">Nombre</label>
                        <input type="text" name="nombre" class="form-control" value="<?= htmlspecialchars($ninio['nombre']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Apellido</label>
                        <input type="text" name="apellido" class="form-control" value="<?= htmlspecialchars($ninio['apellido']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Ciudad</label>
                        <input type="text" name="ciudad" class="form-control" value="<?= htmlspecialchars($ninio['ciudad']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Deseo</label>
                        <input type="text" name="deseo" class="form-control" value="<?= htmlspecialchars($ninio['deseo']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Comportamiento</label>
                        <select name="tipo_ninio" class="form-select">
                            <option value="1" <?= $ninio['tipo_ninio'] == 1 ? 'selected' : '' ?>>1 - Niño Bueno</option>
                            <option value="2" <?= $ninio['tipo_ninio'] == 2 ? 'selected' : '' ?>>2 - Niño Malo (Carbón)</option>
                        </select>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success">Guardar</button>
                        <a href="dashboard.php" class="btn btn-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>