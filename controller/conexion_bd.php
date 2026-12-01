@"
<?php
`$conexion = new mysqli("localhost", "root", "", "usuarios");

if (`$conexion->connect_error) {
    die("Error de conexión: " . `$conexion->connect_error);
}

`$conexion->set_charset("utf8mb4");
"@ | Out-File -FilePath .\conexion_bd.php -Encoding utf8