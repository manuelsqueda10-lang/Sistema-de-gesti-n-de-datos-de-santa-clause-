<?php
class Duende {
    private $id_duende;
    private $nombre;
    private $edad;
    private $especialidad;
    private $turno;
    private $Id_ninio;

    public function __construct($nombre = null, $edad = null, $especialidad = null, $turno = null, $Id_ninio = null, $id_duende = null){
        $this->nombre       = $nombre;
        $this->edad         = $edad;
        $this->especialidad = $especialidad;
        $this->turno        = $turno;
        $this->Id_ninio     = $Id_ninio;
        $this->id_duende    = $id_duende;
    }

    public function alta(){
        include_once('../modelo/Conexionbd.php');
        $con = conection();
        $sql = "INSERT INTO duendes (nombre, edad, especialidad, turno, Id_ninio) 
                VALUES ('$this->nombre', '$this->edad', '$this->especialidad', '$this->turno', '$this->Id_ninio')";
        if(mysqli_query($con, $sql)){
            echo "<script>alert('Duende agregado al taller'); window.location.href='../vista/duendes.php';</script>";
        } else {
            echo "Error: " . mysqli_error($con);
        }
        mysqli_close($con);
    }

    public function actualizar($Id){
        include_once('../modelo/Conexionbd.php');
        $con = conection();
        $sql = "UPDATE duendes SET 
                nombre='$this->nombre', edad='$this->edad', especialidad='$this->especialidad', 
                turno='$this->turno', Id_ninio='$this->Id_ninio' 
                WHERE id_duende = $Id";
        if(mysqli_query($con, $sql)){
            echo "<script>alert('Duende actualizado'); window.location.href='../vista/duendes.php';</script>";
        } else {
            echo "Error: " . mysqli_error($con);
        }
        mysqli_close($con);
    }

    public function eliminar($Id){
        include_once('../modelo/Conexionbd.php');
        $con = conection();
        $sql = "DELETE FROM duendes WHERE id_duende = $Id";
        if(mysqli_query($con, $sql)){
            echo "<script>alert('Duende eliminado'); window.location.href='../vista/duendes.php';</script>";
        } else {
            echo "Error: " . mysqli_error($con);
        }
        mysqli_close($con);
    }
}
?>