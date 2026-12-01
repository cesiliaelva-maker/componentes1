```php
<?php

require "conexion.php";

$nombre = $_POST['nombre'];
$email = $_POST['email'];
$password = $_POST['password'];
$tipo = $_POST['tipo'];

// Proteger la contraseña
$password_hash = password_hash($password, PASSWORD_DEFAULT);

// Guardar el usuario en la base de datos
$sql = "INSERT INTO usuarios (nombre, email, password, tipo)
        VALUES (?, ?, ?, ?)";

$stmt = $conexion->prepare($sql);

$stmt->bind_param("ssss", $nombre, $email, $password_hash, $tipo);

if ($stmt->execute()) {

    echo "Usuario registrado correctamente.";
    echo "<br><a href='login.php'>Ir al login</a>";

} else {

    echo "Error al registrar el usuario.";

}

$stmt->close();
$conexion->close();

?>
```
