```php
<?php

session_start();

// Comprobar que el usuario ha iniciado sesión
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

// Comprobar que sea administrador
if ($_SESSION['tipo'] != 'admin') {
    header("Location: login.php");
    exit;
}

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Administrador</title>
</head>

<body>

<h1>Página del Administrador</h1>

<p>Bienvenido, <?php echo $_SESSION['nombre']; ?></p>

<p>Has iniciado sesión como administrador.</p>

<br>

<a href="logout.php">Cerrar sesión</a>

</body>
</html>
```
