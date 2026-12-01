<?php

$conexion=mysqli_connect("localhost","root","","examen") or die("problema de conexion");


mysqli_query($conexion, "INSERT INTO notas(nota1) VALUES ('$_REQUEST[nota1]')") or die("problam en el select " .  mysqli_error($conexion));
mysqli_close($conexion);


echo '<script>
    window.location.href="entrega3.php";
 </script>';

$conexion = mysqli_connect("localhost","root","","examen")
    or die("Problema de conexion");

$prueba = mysqli_query($conexion, "SELECT * FROM notas")
    or die("ERROR: " . mysqli_error($conexion));

while ($fila = mysqli_fetch_assoc($prueba)) {
    echo "IDENTIFICACION: " . $fila['identificacion'];
    echo " - NOTA: " . $fila['nota1'];
    echo "<br>";
}





?>