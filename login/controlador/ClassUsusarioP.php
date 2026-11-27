<?php
class UsusarioP {
    private $email;
    private $pw;

    public function __construct($email, $pw){
        $this->email = $email;
        $this->pw    = $pw;
    }

    public function login(){
        // Cualquier correo con contraseña '123' entra directo al dashboard
        if (!empty($this->email) && $this->pw === '123'){
            header('Location: ../vista/dashboard.php');
            exit();
        } else {
            echo "<script>
                alert('Datos incorrectos (usa contraseña: 123)');
                window.location.href = '../vista/login.php';
            </script>";
            exit();
        }
    }
}
?>