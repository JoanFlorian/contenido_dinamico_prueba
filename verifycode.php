<?php
    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\Exception;

    require 'src/Exception.php';
    require 'src/PHPMailer.php';
    require 'src/SMTP.php';


session_start();
require_once("database/conection.php");
$db= new Database;
$con = $db ->conectar();
?>
<?php
if (isset($_POST["code_enviar"])){
    $code = $_POST['code'];
        if ($_SESSION['code']==$code){
            header ("Location: newpassword.php");
        }
        elseif($code==""){
            echo '<script> alert("Campos no diligenciados. Por favor diligencia todos los campos.")</script>';
        }
        else{
            echo '<script> alert("Codigo incorrecto. Por favor diligencielo nuevamente")</script>';
        }
    }

?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Formulario Inicio Sesion | CAEC</title>
    <link rel="stylesheet" href="controller/css/style.css">
</head>

<body onload=form1.usuario.focus()>
    

    <div class="login-box">
        <!--crea una caja imaginaria-->
        <a href="index.html"><img src="controller/image/logo.png" class="avatar" alt="Avatar Image"></a>

        <!--insertamos una imagen-->
        <h1>REGISTRO</h1>
        <!--Inserta titulo-->
        
        <form method="POST" name="form" id="form" action="" autocomplete="off">
            <!--crea formularios-->
            <label for="doc">Codigo</label>
            <input type="code" name="code" id="coce" placeholder="Ingrese el Codigo de Recuperacion">

            </select>
            <input type="submit" name="code_enviar" id="code_enviar" value="Validar">
            <!--sirve para crear hiperviculos o enlaces a otras paginas-->
        </form>
    </div>
</body>

</html>

