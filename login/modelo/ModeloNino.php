<?php
include("../controlador/ClassNino.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $accion     = $_POST['accion'] ?? '';
    $Id         = $_POST['Id_ninio'] ?? '';
    $nombre     = $_POST['nombre'] ?? '';
    $apellido   = $_POST['apellido'] ?? '';
    $ciudad     = $_POST['ciudad'] ?? '';
    $deseo      = $_POST['deseo'] ?? '';
    $tipo_ninio = $_POST['tipo_ninio'] ?? 1;

    $nino = new Nino($nombre, $apellido, $ciudad, $deseo, $tipo_ninio, $Id);

    if ($accion == 'agregar') {
        $nino->altaninio();
    } elseif ($accion == 'editar') {
        $nino->actualizar($Id);
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET['eliminar'])) {
    $nino = new Nino();
    $nino->eliminar($_GET['eliminar']);
}
?>