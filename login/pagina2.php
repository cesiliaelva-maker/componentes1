<?php

$archivo = $_FILES['archivo'];

echo "Nombre: " . $archivo['name'];
echo "<br>";
echo "Tamaño: " . $archivo['size'] . " bytes";