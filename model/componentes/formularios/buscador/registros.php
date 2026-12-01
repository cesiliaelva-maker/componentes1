<?php
include 'conec.php';

mysqli_query($conexion,"INSERT INTO registros(nombre,mail,genero) VALUES ('$_REQUEST[nombre]','$_REQUEST[mail]','$_REQUEST[genero]')") or die("problemas en el select " . mysqli_error($conexion));
mysqli_close($conexion);
echo '<script>
    alert("SE HA REGISTRADO CORRECTAMENTE");
    window.location.href="index.html";
 </script>';

?>