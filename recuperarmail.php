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
if (isset($_POST["correo_enviar"])){
    $correo = $_POST['correo'];
    
    
    $sql = $con -> prepare("SELECT * FROM user WHERE '$correo' = email");
    $sql->execute();
    $usuario= $sql->fetch(PDO ::FETCH_ASSOC);
    $Cenviar=$usuario['email'];
        if ($usuario){
            $code = rand(1000,9999);
            session_start();
            $_SESSION['code']=$code;
            $_SESSION['user']=$usuario['user'];
            $mail = new PHPMailer(true);
            try{
                $mail->isSMTP();
                $mail->Host='smtp.gmail.com';
                $mail->SMTPAuth =true;
                $mail->Username='Freefiremailadso@gmail.com';
                $mail->Password='arqz llic liaj iruc';
                $mail->Port = 587;
                $mail->setFrom('freefiremailadso@gmail.com','FREE FIRE');
                $mail->addAddress($Cenviar);


                $mail->isHTML(true);
                $mail->Subject='FREE FIRE RESTABLECER';
                $mail->Body='Su codigo para restablecer la contraseña es el siguiente: '.$_SESSION['code'];
                $mail->AltBody='This is the body in plain text for non-HTML mail clients';

                $mail->send();
                header('Location: verifycode.php');
            }
            catch (Exception $e){
                echo "Mensaje no pudo ser enviado. Mailer error:{$mail->ErrorInfo}";

            }}


        elseif($correo== ""){
            echo '<script> alert("Campos no diligenciados. Por favor diligencia todos los campos.")</script>';
        }
        else{
            echo '<script> alert("Correo no encontrado.")</script>';
        }}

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
            <label for="correo">Email</label>
            <input type="email" name="correo" id="correo" placeholder="Ingrese el Correo Electronico">

            </select>
            <input type="submit" name="correo_enviar" id="registro" value="Validar">
            <!--sirve para crear hiperviculos o enlaces a otras paginas-->
        </form>
    </div>
</body>

</html>

