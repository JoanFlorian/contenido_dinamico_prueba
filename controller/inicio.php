<?php
    session_start();    
    require_once("../database/conection.php");
    $db= new Database;
    $con = $db ->conectar();

    if($_POST["inicio"])
    {
        $nombre = $_POST["usuario"];
        $contra = htmlentities(addslashes($_POST["clave"]));
        

        $sql = $con->prepare("SELECT * FROM user WHERE user= '$nombre'");
        $sql-> execute();
        /* el fetch se usa para recibir un registro y fetchALL para recibir varios registros, ¡fila recibe el numero de registros encontrados! */ 
        $fila = $sql-> fetch();
        
        if(password_verify($contra, $fila['password'])){
            $_SESSION['doc_user']= $fila['doc'];
            $_SESSION['tipo']= $fila['id_tip_user'];
            $_SESSION['user']=$nombre;

            
            if ($_SESSION['tipo']==1){
                header("Location: ../model/admin/index.php");
                exit();
                
            }
            
            elseif ($_SESSION['tipo']==2){
                header("Location: ../model/usuario/index.php");
                exit();
                
            }
            
            elseif ($_SESSION['tipo']==3){
                header("Location: ../model/funcional/index.php");
                exit();
                
            }

        }
        else{
            echo '<script> alert("USUARIO NO ENCONTRADO")</script>';
            echo "<script>window.location='../index.html'</script>";
            }
        }
?>

