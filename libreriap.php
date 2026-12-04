<?php
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
   $direccion=""; 

?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
<meta http-equiv="Expires" content="0" />
<meta http-equiv="Pragma" content="no-cache" />
  <meta http-equiv="Last-Modified" content="0">
  <meta http-equiv="Cache-Control" content="no-cache, mustrevalidate">
  
	<title>Librería Acuarela</title>
  
    
	<link rel="stylesheet" type="text/css" href="css/estilos33.css">
	<link rel="stylesheet" type="text/css" href="css/style6.css">

    
     <link rel="stylesheet" type="text/css" href="css/lightbox.min.css">

        <script src="js/lightbox-plus-jquery.min.js"></script>
    
	<link href="https://fonts.googleapis.com/css?family=Open+Sans:400,600,700" rel="stylesheet">

 <!--
     <div id="sfchg1m3tld38mysr255dl3hxshgmsbmble"></div><script type="text/javascript" src="https://counter2.stat.ovh/private/counter.js?c=hg1m3tld38mysr255dl3hxshgmsbmble&down=async" async></script><noscript><a class="descripcion" href="https://www.contadorvisitasgratis.com" title="conteo de visitas"><img src="https://counter2.stat.ovh/private/contadorvisitasgratis.php?c=hg1m3tld38mysr255dl3hxshgmsbmble" border="0" title="conteo de visitas" alt="conteo de visitas"></a></noscript>
     --->
    <link rel="shortcut icon" type="image/x-icon" href="/A10.png" /> 

    
    <script type = "text/javascript">


    
   /* $(document).bind("contextmenu",function(e) {
 e.preventDefault();
});
        
        $(document).keydown(function(e){
    if(e.which === 123){
       return false;
    }
});*/
    function normalizarTexto(texto) {
    return texto
        .toLowerCase()
        .normalize("NFD")            // separa letras y acentos
        .replace(/[\u0300-\u036f]/g, ""); // elimina acentos
}

function mostrar_valores(datos) {

    const tbody = document.querySelector("#tablaMercaderia tbody");
    tbody.innerHTML = "";

    datos.forEach(item => {
        const fila = document.createElement("tr");

        fila.innerHTML = `
            <td>${item.nombre}</td>
        `;

        fila.addEventListener("click", function () {
            document
                .querySelectorAll("#tablaMercaderia tr")
                .forEach(tr => tr.classList.remove("seleccionado"));

            fila.classList.add("seleccionado");

            // 👇 acá usás los datos seleccionados
            console.log("Seleccionado:", item);
        });

        tbody.appendChild(fila);
    });

}

    
    //guardar datos originales
    
let mercaderiasOriginal = [];

function mostrar_valores(datos) {
    mercaderiasOriginal = datos; // guardamos copia
    renderTabla(datos);
}

function renderTabla(datos) {
    const tbody = document.querySelector("#tablaMercaderia tbody");
    tbody.innerHTML = "";

    datos.forEach(item => {
        const fila = document.createElement("tr");

        fila.innerHTML = `
            <td>${item.nombre}</td>
        `;

        fila.addEventListener("click", () => {
            document.querySelectorAll("#tablaMercaderia tr")
                .forEach(tr => tr.classList.remove("seleccionado"));

            
            fila.classList.add("seleccionado");
            console.log("Seleccionado:", item);
             document.getElementById("preciob").textContent = "$ " + item.precio;
   			 document.getElementById('dimg').src=item.img;
        });

        tbody.appendChild(fila);
    });
    
 
}
    
    
    //filtro 
    document.addEventListener("DOMContentLoaded", () => {

    const input = document.getElementById("search");

    input.addEventListener("keyup", () => {
        const texto = normalizarTexto(input.value.toLowerCase());

        const filtrados = mercaderiasOriginal.filter(item =>
            item.nombre.toLowerCase().includes(texto) ||
            item.id_mercaderia.toString().includes(texto)
        );

        renderTabla(filtrados);
    });

});
    
    
   
    
    
    </script>
    
        	
     <link rel="stylesheet" href="css/font-awesome.min.css">

    
    <style>
  label {
    margin: -10px; /* Espacio más pequeño */
    /* Si quieres que estén muy juntas, podrías poner: */
    /* margin-right: 0; */
  }

        #logo{
                padding-left: 5%;

            
        }
        #dimg{   
            margin-top: -30px;
            margin-bottom: 5px;
            border-radius: 10px;
            width: 200px;
            height: 200px;
            
		}
        
        
        .tabla-container {
    max-height: 300px;   /* altura del scroll */
    overflow-y: auto;
    border: 1px solid #ccc;
}

#tablaMercaderia {
    width: 100%;
    border-collapse: collapse;
}

#tablaMercaderia th,
#tablaMercaderia td {
    padding: 8px;
    border-bottom: 1px solid #ddd;
    cursor: pointer;
}

#tablaMercaderia tr:hover {
    background-color: #f1f1f1;
}

#tablaMercaderia tr.seleccionado {
    background-color: #cce5ff;
}
</style>
    
</head>
<body>

	<div class="wrap">
		<div id="logo"><img src="images/Logo6.png"></div>
            
        <form id= "form2" method="POST" action="<?php echo $_SERVER['PHP_SELF']?>">
        <div class="box">
              <div class="container-1">
                  <span class="icon"><i class="fa fa-search"></i></span>
                  <input name="bbuscar" type="text" id="search" placeholder="Buscar..." />
              </div>
        </div>
 
<div class="tabla-container">
    <table id="tablaMercaderia">
        <thead>
            <tr>
            </tr>
        </thead>
        <tbody>
        </tbody>
    </table>
</div>
            
            
            
            
   <!--     <label id='idb' name='bid'></label>
         <label id='nombreb' name='bnombre'></label>
         <label id='precioc' name='bprecioc' style="color:#EE0000;"></label>
         <label id='preciobd' name='bpreciobd' style="color:#0061EE;"></label>-->
          <br>  
         <label id='preciob' name='bpreciob' style="color:#000000;"></label>
         <center> <img id="dimg" src="" alt=""></center>

         </form>

                
<?php

header("Content-Type: text/html;charset=utf-8");

include("conexion.php");
$conexion = conectar();

$sql = "SELECT id_mercaderia, nombre, precio, concat('imageslib/',img,'.jpg') as img FROM mercaderia where precio!=0 ORDER BY nombre ASC;";
$resultado = $conexion->query($sql);

$datos = [];

if ($resultado && $resultado->num_rows > 0) {
    while ($fila = $resultado->fetch_assoc()) {
        $datos[] = $fila;
    }
}

$conexion->close();
?>

<script>
    const mercaderias = <?php echo json_encode($datos, JSON_UNESCAPED_UNICODE); ?>;
    console.log("Datos recibidos:", mercaderias);
    mostrar_valores(mercaderias);
</script>
              

  
               
                                
		</div>
	</div>

	 <script src="js/jquery-3.2.1.js"></script>
	    	<script src="js/script4.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js" integrity="sha384-wfSDF2E50Y2D1uUdj0O3uMBJnjuUD4Ih7YwaYd1iqfktj0Uod8GCExl3Og8ifwB6" crossorigin="anonymous"></script>
    
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
   
</body>
</html>