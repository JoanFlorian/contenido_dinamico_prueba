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
        <main class=
        <h1> Bienvenido Señ@r <?php echo $fila['nombre']." Su rol es: ".$fila['tip_user'] ?> </h1>
        
        <script src="" async defer></script>
    </body>
</html> 