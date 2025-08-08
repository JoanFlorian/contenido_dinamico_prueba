<?php
session_start();
    require_once("../../database/conection.php");
    $db= new Database;
    $con = $db ->conectar();
    $sql = $con->prepare("SELECT * FROM user INNER JOIN tip_user ON user.id_tip_user = tip_user.id_tip_user");
    $sql->execute();
    $fila= $sql->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <title></title>
        <meta name="description" content="">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="stylesheet" href="../../controller/css/userstyles.css">
    </head>
    <body>
        <table>
            <thead>
                <tr>
                    <td class="table_header">Doc</td>
                    <td class="table_header">Nombre</td>
                    <td class="table_header">User</td>
                    <td class="table_header">Password</td>
                    <td class="table_header">Tipo de usuario</td>
                </tr>
            </thead>
            <tbody>
                
                <?php
                foreach ($fila as $registro) {
                    echo "<tr>";
                    echo "<td>".$registro['doc']."</td>";
                    echo "<td>".$registro['nombre']."</td>";
                    echo "<td>".$registro['user']."</td>";
                    echo "<td>".$registro['password']."</td>";
                    echo "<td>".$registro['tip_user']."</td>";
                    echo "<td>Editar/Eliminar</td>";
                    echo "</tr>";
                }
                ?>
                </tr>
            </tbody>
    </body>
</html> 