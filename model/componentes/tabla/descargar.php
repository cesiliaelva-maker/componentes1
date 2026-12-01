
<?php
  $archivosPermitidos = [
      'pagina1' => 'tabla1.html',
      'pagina2' => 'tabla2.html',
      'pagina3'  => 'tabla3.html',
  ];

  $clave = $_GET['archivo'] ?? '';

  if (!isset($archivosPermitidos[$clave])) {
      http_response_code(404);
      exit('Archivo no permitido.');
  }

  $archivo = $archivosPermitidos[$clave];

  if (!is_file($archivo) || !is_readable($archivo)) {
      http_response_code(404);
      exit('El archivo no existe o no se puede leer.');
  }

  header('Content-Type: application/octet-stream');
  header('Content-Disposition: attachment; filename="' . basename($archivo) . '"');
  header('Content-Length: ' . filesize($archivo));

  readfile($archivo);
  exit;

  ?>