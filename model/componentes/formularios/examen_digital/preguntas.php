<?php

$conexion = mysqli_connect("localhost","root","","examen") 
or die("problema de conexion");

$consulta = mysqli_query($conexion, "SELECT * FROM preguntas");

if (mysqli_num_rows($consulta) > 0) {

    echo '<script>
        alert("El examen ya fue entregado.");
        window.location.href="crear.php";
    </script>';

} else {

    $sql = "INSERT INTO preguntas(respuesta1,respuesta2,respuesta3,respuesta4,respuesta5)
    VALUES (
        '$_REQUEST[respuesta1]',
        '$_REQUEST[respuesta2]',
        '$_REQUEST[respuesta3]',
        '$_REQUEST[respuesta4]',
        '$_REQUEST[respuesta5]'
    )";

    if (mysqli_query($conexion, $sql)) {

        echo '<script>
            alert("Examen entregado, Suerte");
            window.location.href="crear.php";
        </script>';

    } else {

        echo '<script>
            alert("No se pudieron guardar las respuestas.");
            window.location.href="crear.php";
        </script>';
    }
}

mysqli_close($conexion);

?>