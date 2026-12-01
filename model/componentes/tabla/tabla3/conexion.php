<?php

$conexion=mysqli_connect("localhost","root","","tabla3") or die("problema de conexion");

mysqli_query($conexion, "INSERT INTO registros(nombre,apellido,telefono,correo,direccion) VALUES ('$_REQUEST[nombre]','$_REQUEST[apellido]','$_REQUEST[telefono]','$_REQUEST[correo]','$_REQUEST[direccion]')") or die("problam en el select " .  mysqli_error($conexion));
mysqli_close($conexion);


echo '<script>
    alert("Usuario Registrado");
    window.location.href="tabla.html";
 </script>';


?>