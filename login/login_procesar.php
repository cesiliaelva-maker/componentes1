<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
```php
<?php

session_start();

require "conexion.php";

$email = $_POST['email'];
$password = $_POST['password'];

// Buscar al usuario por su email
$sql = "SELECT id, nombre, password, tipo 
        FROM usuarios 
        WHERE email = ?";

$stmt = $conexion->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();

$resultado = $stmt->get_result();

if ($resultado->num_rows == 1) {

    $usuario = $resultado->fetch_assoc();

    // Comprobar la contraseña
    if (password_verify($password, $usuario['password'])) {

        // Guardar datos del usuario en la sesión
        $_SESSION['usuario_id'] = $usuario['id'];
        $_SESSION['nombre'] = $usuario['nombre'];
        $_SESSION['tipo'] = $usuario['tipo'];

        // Enviar al usuario a su página
        if ($usuario['tipo'] == 'admin') {

            header("Location: adm.php");
            exit;

        } elseif ($usuario['tipo'] == 'cliente') {

            header("Location: cliente.php");
            exit;

        } else {

            echo "Tipo de usuario no válido.";

        }

    } else {

        echo "Contraseña incorrecta.";

    }

} else {

    echo "El usuario no existe.";

}

$stmt->close();
$conexion->close();

?>
```
