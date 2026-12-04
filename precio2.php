
<?php

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

$direccion = "";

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
<link rel="stylesheet" type="text/css" href="css/style11.css">

<link rel="stylesheet" type="text/css" href="css/lightbox.min.css">

<script src="js/lightbox-plus-jquery.min.js"></script>

<link href="https://fonts.googleapis.com/css?family=Open+Sans:400,600,700" rel="stylesheet">

<link rel="shortcut icon" type="image/x-icon" href="images/A3.ico" />

<link rel="stylesheet" href="css/font-awesome.min.css">


<style>

/*//////////////////////////////////////////////////////////
   LOGO
//////////////////////////////////////////////////////////*/

#logo {
    width: 100%;
    padding: 0;
    margin: 20px auto 20px auto;
    text-align: center;
}

#logo img {
    display: inline-block;
    margin: 0 auto;
}


/*//////////////////////////////////////////////////////////
   FORMULARIO
//////////////////////////////////////////////////////////*/

#form2{
    width:40%;
    padding:8px 30px 15px 30px;
    border-radius:10px;
    margin:10px auto;
    background-color:#CDC3C1;
    top:-10px;
}


/* ==========================================================
   BUSCADOR
   ========================================================== */

.container-1{
    width:100%;
    vertical-align:middle;
    white-space:nowrap;
    position:relative;
}


.box{
    margin-left:0px;
    width:100%;
    height:42px;
}


/* ==========================================================
   BOTÓN CONSULTAR
   ========================================================== */

#form2 input[type="submit"]{
    width:100%;
    padding:8px 16px;
    border:1px solid #0eb5ed;
    border-radius:5px;
    display:block;
    color:#fff;
    background-color:#0eb5ed;
}


#form2 input[type="submit"]:hover{
    cursor:pointer;
}


/* ==========================================================
   CARRUSEL DEL ARTÍCULO
   ========================================================== */

#carrusel-articulos {

        width:100%;
    position:relative;
    overflow:hidden;
    margin-top:5px;

    /*
     * Oculto inicialmente.
     * Se muestra solamente cuando
     * existe al menos un artículo.
     */

    display:none;

}


/*
   Contenedor de las diapositivas
*/

#carrusel-contenido {

    display:flex;

    width:100%;

    transition:transform 0.35s ease;

}


/*
   Cada artículo ocupa exactamente
   el ancho disponible
*/

.articulo-slide {

    flex:0 0 100%;

    width:100%;

    box-sizing:border-box;

    text-align:center;

}


/* ==========================================================
   DATOS DEL ARTÍCULO
   ========================================================== */

.articulo-slide label {

    width:100%;

    vertical-align:middle;

    font-weight:bold;

    font-size:medium;

    position:relative;

    text-align:center;

    display:block;

    height:auto;

    margin:0 0 10px 0;

    padding:0;

    line-height:1.1;

}


/* Número */

.articulo-numero {

    font-size:medium;
    font-weight:bold;
    margin:0 0 15px 0 !important;
    }


/* Nombre */

.articulo-nombre {

    font-size:medium;

    font-weight:bold;
    
        top:-10px;

}


/* ==========================================================
   IMAGEN
   ========================================================== */

.articulo-slide img {

    margin-top:15px;

    margin-bottom:20px;

    border-radius:10px;

    max-width:100%;

}


/* ==========================================================
   FLECHAS
   ========================================================== */

.flecha-carrusel {

    position:absolute;

    top:50%;

    transform:translateY(-50%);

    width:32px;

    height:32px;

    border:none;

    border-radius:50%;

    background:rgba(0,0,0,0.55);

    color:white;

    font-size:25px;

    line-height:25px;

    padding:0;

    cursor:pointer;

    z-index:20;

    display:none;

}


#flecha-anterior {

    left:2px;

}


#flecha-siguiente {

    right:2px;

}


/* ==========================================================
   INDICADORES
   ========================================================== */

#indicadores-carrusel {

    text-align:center;

    margin-top:-5px;

    margin-bottom:8px;

    /*
     * También ocultos inicialmente.
     */

    display:none;

}


.indicador {

    display:inline-block;

    width:7px;

    height:7px;

    border-radius:50%;

    background:#999;

    margin:0 3px;

    cursor:pointer;

}


.indicador.activo {

    background:#0eb5ed;

}


/* ==========================================================
   RESPONSIVE
   ========================================================== */

@media screen and (max-width:1100px){

    .box{
        width:100%;
        padding-left:0px;
    }

    #form2{
        width:80%;
        padding:15px 30px;
        border-radius:10px;
        margin:20px auto;
        background-color:#CDC3C1;
    }

}


@media screen and (max-width:900px){

    .box{
        display:inline-block;
        padding-left:0px;
    }

}


@media screen and (max-width:700px){

    .box{
        display:inline-block;
        margin-top:5px;
        height:50px;
    }

}


@media screen and (max-width:600px){

    .box{
        display:inline-block;
        margin-top:5px;
        height:50px;
    }

}


@media screen and (max-width:500px){

    .box{
        display:inline-block;
        margin-top:5px;
        height:50px;
    }

}

</style>


<script>

/* ==========================================================
   DATOS DEL ARTÍCULO ACTUAL
   ========================================================== */

var articuloActual = null;


/* ==========================================================
   MOSTRAR ARTÍCULO
   ========================================================== */

function mostrar_valores(
    nombre,
    precioc,
    preciobd,
    precioe,
    id,
    dimg
){

    document.getElementById('nombreb').innerHTML = nombre;

    document.getElementById('precioc').innerHTML =
        "Crédito - $ " + precioc;

    document.getElementById('preciobd').innerHTML =
        "Déb/Bill - $ " + preciobd;

    document.getElementById('preciob').innerHTML =
        "Efectivo - $ " + precioe;

    document.getElementById('idb').innerHTML = id;

    document.getElementById('dimg').src = dimg;

}


/* ==========================================================
   DATOS QUE VIENEN DE PHP
   ========================================================== */

function establecerArticuloActual(
    id,
    nombre,
    precioc,
    preciobd,
    precioe,
    dimg
){

    articuloActual = {

        id: String(id),

        nombre: nombre,

        precioc: precioc,

        preciobd: preciobd,

        precioe: precioe,

        dimg: dimg

    };

}

</script>

</head>


<body>


<div class="wrap">


<!-- ========================================================
     LOGO
     ======================================================== -->

<div id="logo">

    <img src="images/Logo11.png">

</div>


<!-- ========================================================
     FORMULARIO
     ======================================================== -->

<form
    id="form2"
    method="POST"
    action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>"
>


<!-- ========================================================
     BUSCADOR
     ======================================================== -->

<div class="box">

    <div class="container-1">

        <span class="icon">

            <i class="fa fa-search"></i>

        </span>


        <input
            name="bbuscar"
            type="number"
            id="search"
            placeholder="Buscar..."
            autocomplete="off"
        />

    </div>

</div>


<!-- ========================================================
     CARRUSEL
     ======================================================== -->

<div id="carrusel-articulos">


    <button
        type="button"
        id="flecha-anterior"
        class="flecha-carrusel"
        onclick="carruselAnterior()"
    >
        ‹
    </button>


    <div id="carrusel-contenido">

        <!-- Las diapositivas se crean con JavaScript -->

    </div>


    <button
        type="button"
        id="flecha-siguiente"
        class="flecha-carrusel"
        onclick="carruselSiguiente()"
    >
        ›
    </button>


</div>


<div id="indicadores-carrusel"></div>


<!-- ========================================================
     BOTÓN CONSULTAR
     ======================================================== -->

<center>

    <input
        class="form-btn"
        name="btncargar"
        type="submit"
        value="Consultar"
    />

</center>


</form>


<?php


/* ==========================================================
   CONEXIÓN
   ========================================================== */

header("Content-Type: text/html;charset=utf-8");

include("conexion.php");

$conexion = conectar();


/*
 * Evitamos error cuando todavía no se buscó nada.
 */

$b = $_POST['bbuscar'] ?? "";


/* ==========================================================
   VARIABLES
   ========================================================== */

$nombre = "";

$precioe = "";

$preciobd = "";

$precioc = "";

$id = "";

$dimg = "";


/* ==========================================================
   CONSULTA
   ========================================================== */

if($b !== ""){


    $sql = "
        SELECT *
        FROM precios
        WHERE id_juguete = '".$b."'
        ORDER BY id_juguete DESC
    ";


    $resultado = $conexion->query($sql);


    if(
        $resultado &&
        $resultado->num_rows > 0
    ){

        while(
            $row = $resultado->fetch_assoc()
        ){

            $nombre =
                $row['nombre'];


            $precioe =
                $row['precio'];


            $preciobd =
                ($precioe * 10 / 100) + $precioe;


            $precioc =
                ($precioe * 20 / 100) + $precioe;


            $id =
                $row['id_juguete'];


            $dimg =
                "images/" .
                $row['direccion'] .
                "2.jpg";

        }

    }

}


$conexion->close();


/* ==========================================================
   PASAMOS LOS DATOS A JAVASCRIPT
   ========================================================== */

if($id !== ""){

    echo "<script>";

    echo "establecerArticuloActual(" .

        json_encode($id) . "," .

        json_encode($nombre) . "," .

        json_encode($precioc) . "," .

        json_encode($preciobd) . "," .

        json_encode($precioe) . "," .

        json_encode($dimg) .

    ");";

    echo "</script>";

}

?>


</div>


<!-- ========================================================
     JAVASCRIPT DEL CARRUSEL
     ======================================================== -->

<script>


/* ==========================================================
   CONFIGURACIÓN
   ========================================================== */

const MAX_HISTORIAL = 5;

const STORAGE =
    "acuarela_historial_articulos";


let historial = [];

let posicionActual = 0;


/* ==========================================================
   OBTENER HISTORIAL
   ========================================================== */

function obtenerHistorial(){

    try{

        const datos =
            localStorage.getItem(STORAGE);


        if(!datos){

            return [];

        }


        const resultado =
            JSON.parse(datos);


        if(!Array.isArray(resultado)){

            return [];

        }


        return resultado;


    }catch(error){

        return [];

    }

}


/* ==========================================================
   GUARDAR HISTORIAL
   ========================================================== */

function guardarHistorial(){

    localStorage.setItem(

        STORAGE,

        JSON.stringify(historial)

    );

}


/* ==========================================================
   AGREGAR ARTÍCULO
   ========================================================== */

function agregarArticulo(articulo){

    if(!articulo || !articulo.id){

        return;

    }


    /*
     * Eliminamos el artículo si ya existía.
     */

    historial = historial.filter(

        function(item){

            return String(item.id) !==
                   String(articulo.id);

        }

    );


    /*
     * Lo ponemos primero.
     */

    historial.unshift(articulo);


    /*
     * Solamente guardamos 5.
     */

    historial =
        historial.slice(0, MAX_HISTORIAL);


    guardarHistorial();

}


/* ==========================================================
   CREAR UNA DIAPOSITIVA
   ========================================================== */

function crearSlide(articulo){

    const slide =
        document.createElement("div");


    slide.className =
        "articulo-slide";


    /*
     * Número
     */

    const numero =
        document.createElement("label");

    numero.className =
        "articulo-numero";

    numero.textContent =
        articulo.id;


    /*
     * Nombre
     */

    const nombre =
        document.createElement("label");

    nombre.className =
        "articulo-nombre";

    nombre.textContent =
        articulo.nombre;


    /*
     * Crédito
     */

    const credito =
        document.createElement("label");

    credito.style.color =
        "#EE0000";

    credito.textContent =
        "Crédito - $ " +
        articulo.precioc;


    /*
     * Débito
     */

    const debito =
        document.createElement("label");

    debito.style.color =
        "#0061EE";

    debito.textContent =
        "Déb/Bill - $ " +
        articulo.preciobd;


    /*
     * Efectivo
     */

    const efectivo =
        document.createElement("label");

    efectivo.style.color =
        "#000000";

    efectivo.textContent =
        "Efectivo - $ " +
        articulo.precioe;


    /*
     * Imagen
     */

    const imagen =
        document.createElement("img");

    imagen.src =
        articulo.dimg;

    imagen.alt =
        articulo.nombre;


    /*
     * Agregamos todo
     */

    slide.appendChild(numero);

    slide.appendChild(nombre);

    slide.appendChild(credito);

    slide.appendChild(debito);

    slide.appendChild(efectivo);

    slide.appendChild(imagen);


    /*
     * Si tocamos la tarjeta/resultado,
     * hacemos que sea el artículo actual.
     */

    slide.style.cursor = "pointer";


    slide.onclick = function(){

        document.getElementById("search").value =
            articulo.id;


        /*
         * Volvemos a consultar la BD
         * para obtener precios actualizados.
         */

        document.getElementById("form2").submit();

    };


    return slide;

}


/* ==========================================================
   MOSTRAR CARRUSEL
   ========================================================== */

function mostrarHistorial(){

    const carrusel =
        document.getElementById(
            "carrusel-articulos"
        );


    const contenedor =
        document.getElementById(
            "carrusel-contenido"
        );


    const indicadores =
        document.getElementById(
            "indicadores-carrusel"
        );


    contenedor.innerHTML = "";

    indicadores.innerHTML = "";


    /*
     * SI NO HAY HISTORIAL
     *
     * No mostramos absolutamente nada.
     */

    if(historial.length === 0){

        posicionActual = 0;

        carrusel.style.display = "none";

        indicadores.style.display = "none";


        document.getElementById(
            "flecha-anterior"
        ).style.display = "none";


        document.getElementById(
            "flecha-siguiente"
        ).style.display = "none";


        return;

    }


    /*
     * Hay al menos un artículo.
     *
     * Mostramos el carrusel.
     */

    carrusel.style.display = "block";


    /*
     * Creamos las diapositivas.
     */

    historial.forEach(

        function(articulo, indice){

            const slide =
                crearSlide(articulo);


            contenedor.appendChild(slide);


            /*
             * Los indicadores solamente
             * se crean cuando hay 2 o más.
             */

            if(historial.length > 1){

                const indicador =
                    document.createElement("span");


                indicador.className =
                    "indicador";


                indicador.onclick = function(){

                    irAArticulo(indice);

                };


                indicadores.appendChild(indicador);

            }

        }

    );


    /*
     * Si hay más de un artículo,
     * mostramos los indicadores.
     */

    if(historial.length > 1){

        indicadores.style.display = "block";

    }else{

        indicadores.style.display = "none";

    }


    /*
     * Aseguramos una posición válida.
     */

    if(
        posicionActual >= historial.length
    ){

        posicionActual =
            historial.length - 1;

    }


    actualizarCarrusel();

}


/* ==========================================================
   ACTUALIZAR POSICIÓN
   ========================================================== */

function actualizarCarrusel(){

    const contenido =
        document.getElementById(
            "carrusel-contenido"
        );


    contenido.style.transform =
        "translateX(-" +
        (posicionActual * 100) +
        "%)";


    /*
     * Indicadores
     */

    const indicadores =
        document.querySelectorAll(
            ".indicador"
        );


    indicadores.forEach(

        function(indicador, indice){

            if(indice === posicionActual){

                indicador.classList.add(
                    "activo"
                );

            }else{

                indicador.classList.remove(
                    "activo"
                );

            }

        }

    );


    /*
     * Flechas
     *
     * SOLO aparecen cuando hay
     * 2 o más artículos.
     */

    const anterior =
        document.getElementById(
            "flecha-anterior"
        );


    const siguiente =
        document.getElementById(
            "flecha-siguiente"
        );


    if(historial.length >= 2){

        anterior.style.display =
            "block";

        siguiente.style.display =
            "block";

    }else{

        anterior.style.display =
            "none";

        siguiente.style.display =
            "none";

    }

}


/* ==========================================================
   ANTERIOR
   ========================================================== */

function carruselAnterior(){

    if(historial.length < 2){

        return;

    }


    if(posicionActual > 0){

        posicionActual--;

    }else{

        posicionActual =
            historial.length - 1;

    }


    actualizarCarrusel();

}


/* ==========================================================
   SIGUIENTE
   ========================================================== */

function carruselSiguiente(){

    if(historial.length < 2){

        return;

    }


    if(
        posicionActual <
        historial.length - 1
    ){

        posicionActual++;

    }else{

        posicionActual = 0;

    }


    actualizarCarrusel();

}


/* ==========================================================
   IR A UN ARTÍCULO
   ========================================================== */

function irAArticulo(indice){

    if(
        indice < 0 ||
        indice >= historial.length
    ){

        return;

    }


    posicionActual = indice;

    actualizarCarrusel();

}


/* ==========================================================
   SOPORTE PARA DESLIZAR CON EL DEDO
   ========================================================== */

let inicioToque = 0;

let finalToque = 0;


const carrusel =
    document.getElementById(
        "carrusel-articulos"
    );


carrusel.addEventListener(
    "touchstart",
    function(e){

        inicioToque =
            e.changedTouches[0].screenX;

    },
    {passive:true}
);


carrusel.addEventListener(
    "touchend",
    function(e){

        finalToque =
            e.changedTouches[0].screenX;


        const diferencia =
            inicioToque - finalToque;


        /*
         * No hacemos nada si hay
         * menos de 2 artículos.
         */

        if(historial.length < 2){

            return;

        }


        /*
         * Deslizó hacia la izquierda
         */

        if(diferencia > 40){

            carruselSiguiente();

        }


        /*
         * Deslizó hacia la derecha
         */

        if(diferencia < -40){

            carruselAnterior();

        }

    },
    {passive:true}
);


/* ==========================================================
   INICIAR
   ========================================================== */

document.addEventListener(
    "DOMContentLoaded",
    function(){

        /*
         * Primero recuperamos el historial.
         */

        historial =
            obtenerHistorial();


        /*
         * Si PHP encontró un artículo,
         * lo agregamos al historial.
         */

        if(articuloActual){

            agregarArticulo(
                articuloActual
            );


            /*
             * El artículo recién buscado
             * siempre queda primero.
             */

            posicionActual = 0;

        }


        /*
         * Mostramos el carrusel.
         */

        mostrarHistorial();

    }
);

</script>


<script src="js/jquery-3.2.1.js"></script>

<script src="js/script4.js"></script>

<script
src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"
integrity="sha384-wfSDF2E50E2Y1uUd0jO3uMBJnjuUD4Ih7YwaYd1iqkTU0dGCExl3Og8ifwB6"
crossorigin="anonymous">
</script>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>


</body>

</html>

