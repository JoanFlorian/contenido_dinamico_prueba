<?php
session_start();    
require_once("database/conection.php");
$db= new database;
$con = $db ->conectar();
if(isset($_POST['enviar_contra'])){
    $newpassword = $_POST['newpassword'];
    $confirmpassword = $_POST['confirmpassword'];
    $doc= $_SESSION['doc_user'];
    $user=$_SESSION['user'];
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
        $sql= $con->prepare("UPDATE user SET password = ? WHERE user = ?");
        $sql -> execute([$password_cifrado,$user]);
        echo '<script> alert("Contraseña actualizada exitosamente.")</script>';
        header("location : destruircontra.php");
        exit();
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
            <input type="submit" name="enviar_contra" id="inicio" value="Ingresar">
            <a href="#">Recordar Contraseña?</a><br>
            <a href="#">Registrarme?</a>
        </form>
    </div>
</body>

</html>