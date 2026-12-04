<?php


header("Content-Type: text/html;charset=utf-8");


      include ("conexion.php");

    $conexion=  conectar();
     $conexion->set_charset("utf8");

    $cat1 = $_POST['categoria1'];
    $cat2 =$_POST['categoria2'];
    $cat3 =$_POST['categoria3'];
    $img = substr($_POST['imagen'], 0, strlen($_POST['imagen'])-4);
    $nom = $_POST['nombre'];
    $desc = $_POST['descripcion'];
    $med = $_POST['medidas'];
    $inc = $_POST['incluye'];
    $link= $_POST['link'];
    $cantj= $_POST['cantjugadores']; 
    $edad= $_POST['edad'];
    $disp= $_POST['stock'];
    $fechaactual = '2026-11-24';
    $proveedor = 'coronel';
     $codigo = $_POST['codigo'];;


    $sql = "INSERT INTO Producto (categoria1, categoria2,categoria3, direccionimg, nombre, descripcion, tamanio, incluye, link, cantjugadores, edad, disponible, fecha, proveedor, codigo) 
                        VALUES ('".$cat1."','".$cat2."','".$cat3."','".$img."','".$nom."','".$desc."','".$med."','".$inc."','".$link."', '".$cantj."', '".$edad."','".$disp."', '".$fechaactual."', '".$proveedor."', '".$codigo."')";
    

    $query = mysqli_query ($conexion, $sql);

    if($query) {echo "<script> alert('correcto')
    location.href = '../nuevo.php'
    </script>";}
    else {echo "<script> alert('incorrecto')    </script>";};


    mysqli_close($conexion);


?>