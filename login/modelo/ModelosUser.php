<?php
include("../controlador/ClassUsusarioP.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST'){
    $email = $_POST['email'] ?? '';
    $pass  = $_POST['pw'] ?? '';

    if (empty($email) || empty($pass)){
        echo "<script>alert('Llena todos los campos'); window.history.back();</script>";
    } else {
        $user = new UsusarioP($email, $pass);
        $user->login();
    }
}
?>