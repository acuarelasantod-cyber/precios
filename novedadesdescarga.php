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

	<link rel="stylesheet" type="text/css" href="css/estilos30.css">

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

	<div class="wrap">
		<div id="logo"><img src="images/Logo6.png"></div>
        

       		<div class="store-wrapper">
     
				<div class="category_list">
				
                			<a href="novedades" class="category_item" category="novedades">Novedades</a>
                <a href="bebesyni%C3%B1os" class="category_item" category="bebesyniños">Bebés y Niños</a>
				<a href="mu%C3%B1ecas" class="category_item" category="muñecas">Muñecas</a>
				<a href="autos" class="category_item" category="autos">Autos y Motos</a>
                <a href="campo" class="category_item" category="campo">Campo y Construcción</a>
				<a href="juguetes" class="category_item" category="juguetes">Juguetes</a>
                <a href="coleccionables" class="category_item" category="coleccionables">Coleccionables</a>
                <a href="rompecabezas" class="category_item" category="rompecabezas">Rompecabezas</a>	
                <a href="cartas" class="category_item" category="cartas">Cartas</a>
                <a href="peluches" class="category_item" category="peluches">Peluches</a>
                <a href="juegoseducativos" class="category_item" category="juegosaprender">Juegos Educativos</a>
                <a href="juegosdecocina" class="category_item" category="juegoscocina">Juegos de Cocina</a>
				<a href="otrosjuegos" class="category_item" category="juegosotros">Otros Juegos</a>
       			<a href="bazar" class="category_item" category="bazar">Bazar</a>
                <a href="varios" class="category_item" category="varios">Varios</a>	
       			<a href="electronica" class="category_item" category="electronica">Electrónica</a>	
	       	    <a href="mochilas" class="category_item" category="mochilas">Mochilas</a>	
       			<a href="cartucheras" class="category_item" category="cartucheras">Cartucheras</a>	
       				

                           <form action="http://libacuarela.epizy.com/buscar" href="buscar" method="POST" id="searchform">
        <div class="box">
              <div class="container-1">
                  <span class="icon"><i class="fa fa-search"></i></span>
                  <input name="buscar" type="search" id="search" placeholder="Buscar..." />
              </div>
        </div>
         </form>
         
			</div>
            
            
			<section class="products-list ">
                
                
<?php

header("Content-Type: text/html;charset=utf-8");


      include ("conexion.php");

    $conexion=  conectar();


   
    $sql = "(Select * from Producto where categoria3='novedades' order by fecha desc, disponible, id_producto desc)" ;

    $resultado= $conexion->query($sql);

    if($resultado->num_rows>0){
    while($row = $resultado->fetch_assoc()){

  
      $informacion =  '<div class="product-item  lazyLoad" category="'.$row['categoria1'].'">';

        if($row['disponible']=="nuevo"){

        $informacion = $informacion   . '<div class="ribbon-wrapper-green"> <div class="ribbon-green">NUEVO</div> </div>';

        } else if($row['disponible']=="en stock"){

        $informacion = $informacion .'<div class="ribbon-wrapper-blue"> <div class="ribbon-blue">EN STOCK</div> </div>';

        }else if($row['disponible']=="sin stock"){

            $informacion = $informacion  .'<div class="ribbon-wrapper-red"> <div class="ribbon-red">SIN STOCK</div> </div>';

        }

        $informacion = $informacion .'<a class="descripcion" href="images/'.$row['direccionimg'].'.jpg" data-lightbox="imagen'.$row['id_producto'].'" title="
                        <p><u>DESCRIPCIÓN: </u></p> <br /> 
                    <p>'.wordwrap(htmlentities(nl2br($row['descripcion']),ENT_QUOTES,'UTF-8')).'</p>
                               <br /> ';


         if(!empty($row['tamanio'])) {

             $informacion = $informacion .'<p><u>TAMAÑO: </u></p> <br />
                     <p>'.wordwrap(htmlentities(nl2br($row['tamanio']),ENT_QUOTES,'UTF-8')).'</p>
                               <br />  ';

         }
         

        if(!empty($row['incluye'])) {

             $informacion = $informacion .'<p><u>INCLUYE: </u></p> <br /> 
                        '.wordwrap(htmlentities(nl2br($row['incluye']),ENT_QUOTES,'UTF-8')).'
                        <br />    <br /> ';

         }

             if(!empty($row['link'])) {


         $informacion = $informacion .'<a href=&#39'.wordwrap(htmlentities($row['link'],ENT_QUOTES,'UTF-8')).'&#39 target=&#39_blank&#39>Ver video</a>
                                              <br />  <br />';
        
             }


          if(!empty($row['cantjugadores'])) {

             $informacion = $informacion .'<p>Para '.wordwrap(htmlentities($row['cantjugadores'],ENT_QUOTES,'UTF-8')).' jugadores. </p>
                                             <br /> ';

         }


        if(!empty($row['edad'])) {

             $informacion = $informacion .' <p>EDAD RECOMENDADA '.wordwrap(htmlentities($row['edad'],ENT_QUOTES,'UTF-8')).'</p>
                        "><img   src="images/'.$row['direccionimg'].'2.jpg" alt="" title=""></a>
                    <p class="detalle"> Edad: '.wordwrap(htmlentities($row['edad'],ENT_QUOTES,'UTF-8')).'</p>
					<p class=nombre>'.wordwrap(htmlentities($row['nombre'],ENT_QUOTES,'UTF-8')).'</p> 
				</div>';

         }else{

            $informacion = $informacion .' "><img   src="images/'.$row['direccionimg'].'2.jpg" alt="" title=""></a>
                    <p class="detalle">&nbsp</p>
					<p class=nombre>'.wordwrap(htmlentities($row['nombre'],ENT_QUOTES,'UTF-8')).'</p> 
				</div>';

         }

         echo $informacion;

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