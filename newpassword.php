<?php
session_start();    
require_once("database/conection.php");
$db= new Database;
$con = $db ->conectar();
if(isset($_POST['inicio'])){
    $newpassword = $_POST['newpassword'];
    $confirmpassword = $_POST['confirmpassword'];
    $user= $_SESSION['user'];
    $doc= $_SESSION['doc'];
    if($newpassword == "" && $confirmpassword == "" ){
        echo '<script> alert("Por favor diligencie todos los campos.")</script>';
        echo "<script>window.location='newpassword.php'</script>";
    }
    elseif($newpassword != $confirmpassword){
        echo '<script> alert("Las dos contraseñas no son las mismas.")</script>';
        echo "<script>window.location='newpassword.php'</script>";
    }
    else{
        $password_cifrado= password_hash($confirmpassword,PASSWORD_DEFAULT,ARRAY("pass"=>12));
        $sql= $con->prepare("UPDATE user SET password = '$password_cifrado' WHERE user = '$user' AND doc='$doc'");
        $sql -> execute();
        echo '<script> alert("Contraseña actualizada exitosamente.")</script>';
    }
}
?>

<html>

<head>
    <meta charset="utf-8">
    <title>Formulario Inicio Sesion | CAEC</title>
    <link rel="stylesheet" href="controller/css/style.css">
</head>

<body>

    <div class="login-box">
        <a href="index.html"><img src="controller/image/logo.png" class="avatar" alt="Avatar Image"></a>
        <h1>Recuperar Contraseña</h1>
        <form method="POST" name="form1" id="form1" autocomplete="off">
            <!-- USERNAME INPUT -->
            <label for="newpassword">Nueva Contraseña</label>
            <input type="password" name="newpassword" id="newpassword" placeholder="Ingrese Nueva Contraseña">
            <!-- PASSWORD INPUT -->
            <label for="doc">Confirme Contraseña</label>
            <input type="password" name="confirmpassword" id="confirmpassword" placeholder="Confirme Su Nueva Contraseña">
            <input type="submit" name="inicio" id="inicio" value="Ingresar">
            <a href="#">Recordar Contraseña?</a><br>
            <a href="#">Registrarme?</a>
        </form>
    </div>
</body>

</html>