<?php

$conexion=mysqli_connect("localhost","root","","examen") or die("problema de conexion");

mysqli_query($conexion, "INSERT INTO respuesta(estudiantes,identificacion,respuesta1,respuesta2,respuesta3,respuesta4,respuesta5) VALUES ('$_REQUEST[estudiantes]','$_REQUEST[identificacion]','$_REQUEST[respuesta1]','$_REQUEST[respuesta2]','$_REQUEST[respuesta3]','$_REQUEST[respuesta4]','$_REQUEST[respuesta5]')") or die("problam en el select " .  mysqli_error($conexion));
mysqli_close($conexion);


echo '<script>
    alert("Examen entregado,Suerte");
    window.location.href="index.html";
 </script>';


?>

<?php

$conexion=mysqli_connect("localhost","root","","examen") or die("problema de conexion");

mysqli_query($conexion, "INSERT INTO preguntas(respuesta1,respuesta2,respuesta3,respuesta4,respuesta5) VALUES ('$_REQUEST[respuesta1]','$_REQUEST[respuesta2]','$_REQUEST[respuesta3]','$_REQUEST[respuesta4]','$_REQUEST[respuesta5]')") or die("problam en el select " .  mysqli_error($conexion));
mysqli_close($conexion);


echo '<script>
    alert("Examen entregado,Suerte");
    window.location.href="crear.php";
 </script>';


?>