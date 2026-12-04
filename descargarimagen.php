<?php
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
<meta http-equiv="Cache-Control" content="no-cache" />
<meta http-equiv="Expires" content="0" />
<meta http-equiv="Pragma" content="no-cache" />

	<title>Librería Acuarela</title>

	<link rel="stylesheet" type="text/css" href="css/estilodescargas.css">

     <link rel="stylesheet" type="text/css" href="css/lightbox.min.css">

        <script src="js/lightbox-plus-jquery.min.js"></script>
    
	<link href="https://fonts.googleapis.com/css?family=Open+Sans:400,600,700" rel="stylesheet">

 
     <!--
     <div id="sfchg1m3tld38mysr255dl3hxshgmsbmble"></div><script type="text/javascript" src="https://counter2.stat.ovh/private/counter.js?c=hg1m3tld38mysr255dl3hxshgmsbmble&down=async" async></script><noscript><a class="descripcion" href="https://www.contadorvisitasgratis.com" title="conteo de visitas"><img src="https://counter2.stat.ovh/private/contadorvisitasgratis.php?c=hg1m3tld38mysr255dl3hxshgmsbmble" border="0" title="conteo de visitas" alt="conteo de visitas"></a></noscript>
    --->
    
    <link rel="shortcut icon" type="image/x-icon" href="images/A3.ico" />

        <script>
    
    $(document).bind("contextmenu",function(e) {
 e.preventDefault();
});
        
        $(document).keydown(function(e){
    if(e.which === 123){
       return false;
    }
});
    
    </script>
    
    
    <script src="https://polyfill.io/v2/polyfill.min.js?features=IntersectionObserver"></script>
    	
     <link rel="stylesheet" href="css/font-awesome.min.css">

</head>
<body>

                
                
<?php

header("Content-Type: text/html;charset=utf-8");


      include ("conexion.php");

    $conexion=  conectar();


   
    $sql = "(Select * from Producto where categoria3='novedades' order by fecha desc, disponible, id_producto desc)" ;

    $resultado= $conexion->query($sql);

    if($resultado->num_rows>0){
    while($row = $resultado->fetch_assoc()){



    }

    }
    $conexion->close();

    ?>
               
                                
			</section>
		</div>
	</div>


    
	 <script src="js/jquery-3.2.1.js"></script>
	    	<script src="js/script4.js"></script>
	<script> 	$('.category_list .category_item[category="novedades"]').addClass('ct_item-active');</script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js" integrity="sha384-wfSDF2E50Y2D1uUdj0O3uMBJnjuUD4Ih7YwaYd1iqfktj0Uod8GCExl3Og8ifwB6" crossorigin="anonymous"></script>
    
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
   
</body>
</html>