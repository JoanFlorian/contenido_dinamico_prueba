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
        <script src="busqueda.js"></script>
        <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    </head>
    <body>
        <div>
        <a href="index.php"><button class="back"> Regresar </button></a>
        <label>Buscar:</label>
        <input type="text" name="caja-busqueda" id="caja-busqueda"/>

</div>
        <table>
            <thead>
                <tr>
                    <td class="table_header">Doc</td>
                    <td class="table_header">Nombre</td>
                    <td class="table_header">User</td>
                    <td class="table_header">Tipo de usuario</td>
                    <td class="table_header">Action</td>
                </tr>
            </thead>
            <tbody class="datos">
                
                <?php

        $sql1 = $con->prepare(query:"SELECT * FROM user INNER JOIN tip_user ON user.id_tip_user = tip_user.id_tip_user");
        $sql1->execute();
        $resultado1 = $sql1->fetchAll(PDO::FETCH_ASSOC);
        foreach ($resultado1 as $resul) {
        

        ?>

    </thead>

        <tbody>
            <tr>
                <td>
                    <label for=""><?php echo $resul['doc'] ?></label>
                </td>
                <td>
                <label for=""><?php echo $resul['nombre'] ?></label>
                </td>

                <td>
                    <label for=""><?php echo $resul['user'] ?></label>
                </td>

                <td>
                <label for=""><?php echo $resul['tip_user'] ?></label>
                </td>

                <td>
                <a href="" onclick="window.open
                ('update.php?id=<?php echo $resul['doc'] ?>','','width=700,height=500, toolbar=NO');
                void(null);"> <button type="button" class="btn btn-danger"> ACTUALIZAR/ELIMINAR </button>
                </a>
                </td>
                
            </tr>
        <?php } ?>
        </tbody>
    
    </table>

</body>
</html>