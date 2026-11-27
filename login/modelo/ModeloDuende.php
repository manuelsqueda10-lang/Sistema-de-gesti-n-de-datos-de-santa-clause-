<?php
include("../controlador/ClassDuende.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $accion       = $_POST['accion'] ?? '';
    $id_duende    = $_POST['id_duende'] ?? '';
    $nombre       = $_POST['nombre'] ?? '';
    $edad         = $_POST['edad'] ?? '';
    $especialidad = $_POST['especialidad'] ?? '';
    $turno        = $_POST['turno'] ?? '';
    $Id_ninio     = $_POST['Id_ninio'] ?? '';

    $duende = new Duende($nombre, $edad, $especialidad, $turno, $Id_ninio, $id_duende);

    if ($accion == 'agregar') {
        $duende->alta();
    } elseif ($accion == 'editar') {
        $duende->actualizar($id_duende);
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET['eliminar'])) {
    $duende = new Duende();
    $duende->eliminar($_GET['eliminar']);
}
?>