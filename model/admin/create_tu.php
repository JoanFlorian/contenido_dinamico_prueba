<?php
    session_start();
    require_once("../../database/conection.php");
    $db= new Database;
    $con = $db ->conectar();
    $doc= $_SESSION['doc_user'];
    $sql = $con->prepare("SELECT * FROM `user` INNER JOIN tip_user ON user.id_tip_user = tip_user.id_tip_user WHERE user.doc = $doc;");
    $sql->execute();
    $fila = $sql->fetch();
?>
<?php
if(isset($_POST['cerrar-sesion'])){
    session_destroy();
    header('location: ../../index.html');
}
?>
<?php
if(isset($_POST['guardar'])){
    $tp= $_POST["tp"];
    $sql= $con -> prepare("SELECT tip_user FROM tip_user WHERE '$tp'= tip_user");
    $sql->execute();
    $fila = $sql->fetch();
    if($fila){
        echo '<script> alert("El tipo de usuario ya esta creado")</script>';
        echo '<script> window.location "create_tu.php"</script>';
    }
    else if ($tp==""){
        echo '<script> alert("Datos vacios por favor diligencie.")</script>';
    }
    else{
        $insert= $con -> prepare("INSERT INTO tip_user (tip_user) VALUES('$tp')");
        $insert -> execute();
        echo '<script> alert("Se inserto en el registro")</script>';
        echo '<script> window.location "create_tu.php" </script>';
    }
}
?>
<?php
    $con = $db ->conectar();
    $doc= $_SESSION['doc_user'];
    $sql = $con->prepare("SELECT * FROM `user` INNER JOIN tip_user ON user.id_tip_user = tip_user.id_tip_user WHERE user.doc = $doc;");
    $sql->execute();
    $fila = $sql->fetch();
?>

<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <title></title>
        <meta name="description" content="">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="stylesheet" href="">
    </head>
    <body>
        <h1>MODULO DE CREACION DE ROLES DE <?php echo $fila['nombre']." Su rol es: ".$fila['tip_user'] ?> </h1>
        <form method="POST">
            <input type="submit" value="Cerrar Sesion" name="cerrar-sesion">
        </form>
        <table style="border:2">
            <form action="" method="POST" name="save_tu" autocomplete="off">
                <h2> Registros Tipo de Usuario</h2>
                <input type="text" name="tp" placeholder="Ingrese Tipo Usuario" style="text-transform: lowercase;">
                <input type="submit" name="guardar" value="Guardar">
            </form>
        </table>
    </body>
    </html>
