<?php

header('Content-Type: text/html; charset=UTF-8'); 

function conectar(){

    $servidor = "sql212.epizy.com";
    $nombreusuario = "epiz_25619330";
    $password = "iJ3E3Uuljym";
    $db = "epiz_25619330_acuarela";

    $conexion = new mysqli($servidor, $nombreusuario, $password, $db);
    $conexion->set_charset("utf8");

    //mysql_query("SET NAMES 'UTF8'");

    if($conexion->connect_error){

        die("Conecxión fallida: " + $conexion->connect_error);

    }
    return $conexion;
    
}



?>