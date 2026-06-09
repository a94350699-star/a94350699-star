<?php
    $servidor = "localhost";
    $usuairo = "root";   
    $clave ="";
    $baseDeDatos = "mesa_de_ayuda";
    $enlace = mysqli_connect ($servidor, $usuairo, $clave, $baseDeDatos);

?>

<!DOCTYPE html>
    <head>
        <meta charset="utf-8">
        <title>MESA DE AYUDA</title>
</head>
<body>

    <form action="#" name="nombre" method="post">

    <input type="text" name="Nombre" placeholder="Nombre">
    <input type="text" name="Correo" placeholder="Correo">
    <input type="text" name="Problema" placeholder="Problema">
    <input type="text" name="Descripción" placeholder="Descripción">

    <input type="submit" name="registro">
    <input type="reset">

</form>

</body>


<?php
if(isset($_POST ['registro'])){

$Nombre= $_POST ['Nombre'];
$Correo= $_POST ['Correo'];
$Problema= $_POST ['Problema'];
$Descripción= $_POST ['Descripción'];

$insertarDatos = "INSERT INTO datos VALUES('$Nombre','$Correo','$Problema','$Descripción')";

$ejecutarInsertar =mysqli_query ($enlace, $insertarDatos);

}


?>