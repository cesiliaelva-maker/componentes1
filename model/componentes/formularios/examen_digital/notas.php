<?php
$conexion=mysqli_connect("localhost","root","","examen") or die("problema de conexion");

mysqli_query($conexion, "INSERT INTO notas(nota1) VALUES ('$_REQUEST[nota1]')") or die("problam en el select " .mysqli_error($conexion));
mysqli_close($conexion);

echo '<script>
       window.location.href="entrega.php";
    </script>';


    


?>