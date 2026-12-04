<html>
<head>
<meta charset="utf-8">
<title>Formulario de Registro SCIII</title>
<link href="estilos.css" rel="stylesheet" type="text/css">
</head>

<body>

<div class="group">

    <form action="cargar.php" method="POST">

    <div class="form-group">
        <label for="exampleFormControlSelect2">Categoría 1</label>
    <select name="categoria1" class="form-control">
                    <option>verano</option>
                <option>navidad</option>
                <option>varios</option>
            <option>cartucheras</option>
        <option>mochilas</option>
        <option>carpetas</option>
        <option>libreria</option>
        <option>bebesyniños</option>
        <option>muñecas</option>
        <option>autos</option>
        <option>campo</option>
        <option>juguetes</option>
        <option>coleccionables</option>
        <option>rompecabezas</option>
        <option>cartas</option>
        <option>peluches</option>
        <option>juegosaprender</option>
        <option>juegoscocina</option>
        <option>juegosotros</option>
        <option>bazar</option>
        <option>electronica</option>
                    <option>marroquineria</option>

        

    

    </select>
    </div>

    <div class="form-group">
        <label for="exampleFormControlSelect2">Categoría 2</label>
    <select name="categoria2" class="form-control">
    <option></option>
        <option>bebesyniños</option>
        <option>muñecas</option>
        <option>autos</option>
        <option>juguetes</option>
        <option>coleccionables</option>
        <option>rompecabezas</option>
        <option>cartas</option>
        <option>campo</option>
        <option>peluches</option>
        <option>juegosaprender</option>
        <option>juegoscocina</option>
        <option>juegosotros</option>
        <option>bazar</option>
        <option>electronica</option>
    </select>
    </div>

    <div class="form-group">
        <label for="exampleFormControlSelect2">Categoría 3</label>
    <select name="categoria3" class="form-control">
    <option>novedades</option>

    </select>
    </div>

    <div class="form-group">
        <label for="exampleFormControlFile1">Imagen</label>
        <input type="file" name="imagen" class="form-control-file" id="exampleFormControlFile1">
    </div>


        <label for="Username">Nombre </label>
        <input type="text" name="nombre" class="form-input" />          

    <div class="form-group">
        <label for="exampleFormControlTextarea1">Descipcion</label>
        <textarea class="form-control" name="descripcion" id="exampleFormControlTextarea1" rows="10"></textarea>
    </div>

    <div class="form-group">
        <label for="exampleFormControlTextarea1">Medidas</label>
        <textarea class="form-control"  name="medidas" id="exampleFormControlTextarea1" rows="10"></textarea>
    </div>

        <div class="form-group">
        <label for="exampleFormControlTextarea1">Incluye</label>
        <textarea class="form-control" name="incluye" id="exampleFormControlTextarea1" rows="10"></textarea>
    </div>

        <label for="Username">Link </label>
        <input type="text" name="link" class="form-input" />      

    
        <label for="Username">Cantidad de jugadores </label>
        <input type="text" name="cantjugadores" class="form-input" />      


        <label for="Username">Edad </label>
        <input type="text" name="edad" class="form-input" />   

            <label for="Username">Código </label>
        <input type="text" name="codigo" class="form-input" />      

        <label for="Disponible">Disponibilidad</label>
        <select  name="stock" class="form-control">
        <option>nuevo</option>
        <option>en stock</option>
        <option>sin stock</option>
    </select>

    


    <center> <input class="form-btn" name="btncargar" type="submit" value="Cargar" /></center>

    </form>

</div>
</body>
</html>