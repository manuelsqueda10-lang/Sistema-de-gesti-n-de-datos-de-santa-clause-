<?php
class Nino {
    private $Id_ninio;
    private $nombre;
    private $apellido;
    private $ciudad;
    private $deseo;
    private $tipo_ninio;

    public function __construct($nombre = null, $apellido = null, $ciudad = null, $deseo = null, $tipo_ninio = null, $Id_ninio = null){
        $this->nombre     = $nombre;
        $this->apellido   = $apellido;
        $this->ciudad     = $ciudad;
        $this->deseo      = ($tipo_ninio == 2 || empty($deseo)) ? 'Carbon' : $deseo;
        $this->tipo_ninio = $tipo_ninio;
        $this->Id_ninio   = $Id_ninio;
    }

    public function altaninio(){
        include_once('../modelo/Conexionbd.php');
        $con = conection();
        $sql = "INSERT INTO lista_buenos_malos (nombre, apellido, ciudad, deseo, tipo_ninio) 
                VALUES ('$this->nombre', '$this->apellido', '$this->ciudad', '$this->deseo', '$this->tipo_ninio')";
        if(mysqli_query($con, $sql)){
            echo "<script>alert('Niño registrado'); window.location.href='../vista/dashboard.php';</script>";
        } else {
            echo "Error: " . mysqli_error($con);
        }
        mysqli_close($con);
    }

    public function actualizar($Id){
        include_once('../modelo/Conexionbd.php');
        $con = conection();
        $sql = "UPDATE lista_buenos_malos SET 
                nombre='$this->nombre', apellido='$this->apellido', ciudad='$this->ciudad', 
                deseo='$this->deseo', tipo_ninio='$this->tipo_ninio' 
                WHERE Id_ninio = $Id";
        if(mysqli_query($con, $sql)){
            echo "<script>alert('Niño actualizado'); window.location.href='../vista/dashboard.php';</script>";
        } else {
            echo "Error: " . mysqli_error($con);
        }
        mysqli_close($con);
    }

    public function eliminar($Id){
        include_once('../modelo/Conexionbd.php');
        $con = conection();
        $sql = "DELETE FROM lista_buenos_malos WHERE Id_ninio = $Id";
        if(mysqli_query($con, $sql)){
            echo "<script>alert('Registro eliminado'); window.location.href='../vista/dashboard.php';</script>";
        } else {
            echo "Error: " . mysqli_error($con);
        }
        mysqli_close($con);
    }
}
?>