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
<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <title></title>
        <meta name="description" content="">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="stylesheet" href="../../controller/css/adminstyles.css">
    </head>
    <body>
        <header class="header">
        <h1> Bienvenido Señ@r <?php echo $fila['nombre']." Su rol es: ".$fila['tip_user'] ?> </h1>
        <form method="POST">
            <input type="submit" class="cerrarsesion" value="Cerrar Sesion" name="cerrar-sesion">
        </form>
        </header>
        <main>
        <div class=titles>
        <a href="create_tu.php">Tipos Usuarios </a>
        <a href="create_us.php">Usuarios </a>
        </div>
        <div class="images">
            <img src="../../controller/image/tip_users.png" width="380px" height="200px">
            <a href="users.php"><img src="../../controller/image/user.jpg" width="250px" height="200px"></a>
        <script src="" async defer></script>
        </main>
    </body>
</html> 