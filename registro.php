<?php
session_start();
require_once("database/conection.php");
$db= new Database;
$con = $db ->conectar();
?>
<?php
if (isset($_POST["registro"])){
    $doc = $_POST['doc'];
    $nombre = $_POST['nombre'];
    $user = $_POST['usuario-r'];
    $pass = $_POST['password-r'];
    $email= $_POST['email'];
    $rol = $_POST['tipo_usuario'];
    
    $validacion = $con -> prepare("SELECT * FROM user WHERE '$doc' = doc OR user = '$user'");
    $validacion->execute();
    $fila= $validacion->fetchALL(PDO ::FETCH_ASSOC);
        if ($fila){
            echo '<script> alert("El usuario ya ha sido registrado.")</script>';
        }
        elseif($doc=="" ||  $nombre =="" && $user=="" && $pass== "" && $rol==""){
            echo '<script> alert("Campos no diligenciados. Por favor diligencia todos los campos.")</script>';
        }
        else{
            $password_cifrado= password_hash($pass,PASSWORD_DEFAULT,ARRAY("pass"=>12));
            $insert = $con->prepare("INSERT INTO user(doc,nombre,user,password,id_tip_user,email) VALUES('$doc','$nombre','$user','$password_cifrado','$rol','$email')");
            $insert->execute();
            echo '<script> alert("Usuario registrado exitosamente.")</script>';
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
        
        <form method="POST" name="form1" id="form1" action="registro.php" autocomplete="off">
            <!--crea formularios-->
            <label for="doc">Doc</label>
            <input type="number" name="doc" id="doc" placeholder="Ingrese Documento">

                <label for="nombre">Nombre</label>
            <input type="text" name="nombre" id="nombre" placeholder="Ingrese Nombre">

            <label for="usuario">usuario </label>
            <!-- etiqueta lo que se le muestra el usuario -->
            <input type="text" name="usuario-r" id="usuario-r" placeholder="Digite Usuario">
            <!-- Caja de texto donde el usuario digite texto -->
            <label for="password">Password</label>
            <input type="password" name="password-r" id="password-r" placeholder="Ingrese Contraseña" >
            <label for="password">Email</label>
            <input type="email" name="email" id="email" placeholder="Ingrese Email" >
            <!-- caja de texto donde el usuario coloca la contraseña -->
            <select class="input-registro" id="tipo_usuario" name="tipo_usuario" value="tipo_usuario" >
                <option class="input-registro" value="">Seleccione Tipo Usuario</option>
                <?php
                $control= $con -> prepare(query: "SELECT * FROM tip_user");
                $control-> execute();
                while ($tp = $control->fetch(mode: PDO ::FETCH_ASSOC))
                {
                    echo "<option value=" . $tp['id_tip_user'] .">" . $tp['tip_user'] . "</option>";
                }
                ?>
            </select>
            <input type="submit" name="registro" id="registro" value="Validar">
            <!--sirve para crear hiperviculos o enlaces a otras paginas-->
        </form>
    </div>
</body>

</html>

