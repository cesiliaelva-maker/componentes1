<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<?php

session_start();

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

echo "Bienvenido, " . htmlspecialchars($_SESSION['nombre']);
?>

<h1>Panel de usuario</h1>

<a href="logout.php">Cerrar sesión</a>

    



</body>
</html>