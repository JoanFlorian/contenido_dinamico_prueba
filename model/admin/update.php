<?php
require_once("../../database/conection.php");
$db= new Database;
$con = $db->conectar();
$sql = $con->prepare("SELECT * FROM user INNER JOIN tip_user ON user.id_tip_user = tip_user.id_tip_user WHERE user.doc = '".$_GET['id']."'");
$sql->execute();
$fila= $sql->fetch();
?>
<?php
if(isset($_POST['update'])){
    $doc=$_POST['doc'];
    $nombre=$_POST['nombre'];
    $user=$_POST['user'];
    $tip_user=$_POST['id_tip_user'];
    $update= $con->prepare("UPDATE user SET doc = '$doc', nombre = '$nombre', user ='$user', id_tip_user = '$tip_user' WHERE doc = '".$_GET['id']."'");
    $update->execute();
    echo "<script>alert('Usuario actualizado');</script>";
}
elseif(isset($_POST['delete'])){
    $doc=$_POST['doc'];
    $delete= $con->prepare("DELETE FROM user WHERE doc = $doc");
    $delete->execute();
    echo "<script>alert('Usuario eliminado');</script>";
}
?>
<!DOCTYPE html>
<html>
    <script>
        function centrar(){
            iz=(screen.width-document.body.clientwidth)/2;
            de=(screen.height-document.body.clientheight)/2;
            moveTo(iz,de);

        }
    </script>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <title></title>
        <meta name="description" content="">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="stylesheet" href="">
    </head>
    <body onload="centrar()">
        <h1> Actualizar Usuario</h1>
        <table>
        <form  method="post">
            <tr>
            <td><label for="">Documento</label></td>
            <td><input type="text" name="doc" value="<?php echo $fila['doc'] ?>" required></td>
            </tr>
            <tr>
            <td> <label for="">Nombre</label></td>
            <td><input type="text" name="nombre" value="<?php echo $fila['nombre'] ?>" required></td>
            </tr>
            <tr>
            <td><label for="">Usuario</label></td>
            <td><input type="text" name="user" value="<?php echo $fila['user'] ?>" required></td>
            <tr>
            <td><label for="">Tipo de usuario</label></td>
            <td> <select name="id_tip_user">
                <option value="<?php echo $fila['id_tip_user'] ?>"><?php echo $fila['tip_user'] ?></option>
                <?php
                $sql1 = $con->prepare("SELECT * FROM tip_user");
                $sql1->execute();
                while($fila1 = $sql1->fetch(PDO::FETCH_ASSOC)){
                    if ($fila['tip_user']!= $fila1['tip_user']){
                        echo "<option value='".$fila1['id_tip_user']."'>".$fila1['tip_user']."</option>";
                    }
                }
                ?>
            </select></td>
            </tr>
            <tr>
            <td><button type="submit" name="update">Actualizar</button></td>
            <td><button type="submit" name="delete">Eliminar</button></td>
            </tr>
            </form>
        </table>
        
        <script src="" async defer></script>
    </body>
</html>