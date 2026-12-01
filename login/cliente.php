
<?php

session_start();

// Comprobar que el usuario ha iniciado sesión
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

// Comprobar que sea cliente
if ($_SESSION['tipo'] != 'cliente') {
    header("Location: login.php");
    exit;
}

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Cliente</title>
</head>

<body>

<h1>Página del Cliente</h1>

<p>Bienvenido, <?php echo $_SESSION['nombre']; ?></p>

<p>Has iniciado sesión como cliente.</p>

<br>

<a href="logout.php">Cerrar sesión</a>

</body>
</html>

