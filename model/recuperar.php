<?php
session_start();    
require_once("../database/conection.php");
$db= new Database;
$con = $db ->conectar();
if(isset($_GET['inicio'])){
    $user = $_GET['usuario'];
    $doc = $_GET['doc'];
    $sql = $con->prepare("SELECT * FROM user WHERE user = '$user' AND doc = '$doc'");
    $sql->execute();
    $fila= $sql -> fetch();
    $_SESSION['user'] =$fila['user'];
    $_SESSION['doc'] =$fila['doc'];
    if($fila){
        echo '<script> alert("Usuario encontrado.")</script>';
        echo "<script>window.location='../newpassword.php'</script>";
    }
    elseif($user == "" && $doc == ""){
        echo '<script> alert("Por favor diligencie todos los campos.")</script>';
        echo "<script>window.location='../recuperarpass.html'</script>";
    }
    else{
        echo '<script> alert("Usuario no encontrado.")</script>';
        echo "<script>window.location='../recuperarpass.html'</script>";
    }
}
