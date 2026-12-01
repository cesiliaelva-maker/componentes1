
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Registro</title>
</head>
<body>

<h1>Crear cuenta</h1>

<form action="registrar.php" method="POST">

    <label>Nombre:</label>
    <input type="text" name="nombre" required>
    <br><br>

    <label>Email:</label>
    <input type="email" name="email" required>
    <br><br>

    <label>Contraseña:</label>
    <input type="password" name="password" required>
    <br><br>

    <label>Tipo de usuario:</label>
    <select name="tipo" required>
        <option value="cliente">Cliente</option>
        <option value="admin">Administrador</option>
    </select>
    <br><br>

    <button type="submit">Registrarse</button>

</form>

</body>
</html>

