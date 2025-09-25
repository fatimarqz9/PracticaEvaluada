<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?=$title?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body>
          <nav class="navbar navbar-expand-lg navbar-light bg-light">
  <div class="container-fluid">
    <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
      <div class="navbar-nav">
        <a class="nav-link" href="../public/">Home</a>
        <a class="nav-link" href="inicio">Inicio</a>
        <a class="nav-link" href="lenguajes">Lenguajes</a>
        <a class="nav-link" href="contactar">Contactar</a>
      </div>
    </div>
  </div>
</nav>
    <h1>Contactar</h1>

    <form action="" method="post">
        <label for="correo">Correo: </label> 
        <input type="text" id="correo" name="correo"><br>
        
        <label for="telefono">Telefono: </label> 
        <input type="text" id="telefono" name="telefono"><br>

        
        <label for="dui">DUI: </label> 
        <input type="text" id="dui" name="dui"><br>
    </form>
</body>
</html>


<?php

if($_SERVER["REQUEST_METHOD"] === "post"){
    $correo = $_POST["correo"];
    $dui = $_POST["dui"];
    $telefono = $_POST["telefono"];

}


?>