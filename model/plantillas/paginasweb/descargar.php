<?php
$archivo = $_GET['archivo'];

$arra =['pagina-personal'=>['paginapersonal/app/forms/form-user-contact.php','paginapersonal/app/forms/forms-controller.php','paginapersonal/app/helpers/forms-helpers.php','paginapersonal/app/sys/db.php','paginapersonal/app/index.php','paginapersonal/public/css/estilos_min.css','paginapersonal/public/css/estilos.css','paginapersonal/public/img/alvaro.jpg','paginapersonal/public/img/componentes.png','paginapersonal/public/img/ordenador_movil.png','paginapersonal/public/js/form-validator_min.js','paginapersonal/public/js/form-validator.js','paginapersonal/public/js/main_min.js','paginapersonal/public/js/main.js','paginapersonal/public/js/pagina_min.js','paginapersonal/public/js/pagina.js','paginapersonal/cv.html','paginapersonal/db.sql','paginapersonal/index.html'],
        'landing'=>['landingpage/css/estilos.css','landingpage/img/fondo-degradado.jpg','landingpage/img/programa.svg','landingpage/js/landing.js','landingpage/db.sql','landingpage/descripcion.php','landingpage/index.php','landingpage/modal.php','landingpage/panel.php','landingpage/preguntas.php'],
        'corporativa'=>['paginacorporativa/css/estilos.css','paginacorporativa/img/avanza_con_esah_web.jpg.webp','paginacorporativa/img/beneficios-esah-practicas.jpg.webp','paginacorporativa/img/beneficios-esah-profesores.jpg.webp','paginacorporativa/img/camarrero.jpg','paginacorporativa/img/chef.jpg','paginacorporativa/img/cursos-turismo-silueta.png.webp','paginacorporativa/img/explaining-work.jpg','paginacorporativa/img/logotipo.png','paginacorporativa/img/mejores-practicas.png.webp','paginacorporativa/img/silueta-4.png.webp','paginacorporativa/js/js.js','paginacorporativa/contacto.php','paginacorporativa/index.php','paginacorporativa/propuesta.php']
];


$zip = new ZipArchive();

$nombreZip = __DIR__ . '/archivo_temporal.zip';

if ($zip->open($nombreZip, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== TRUE) {
    exit("No se pudo crear el ZIP");
}

foreach ($arra as $indice => $value) {
   
foreach ($value as $value2) {
    if($archivo ==  $indice){

if (!file_exists(__DIR__.'/'.$value2)) {
    exit("No existe: " . $value2);
}

if (!$zip->addFile(__DIR__.'/'.$value2, $value2)) {
    exit("No se pudo añadir ".$value2);
    }
   }
  }
}

if (!$zip->close()) {
    exit("No se pudo cerrar el ZIP");
}

if (!file_exists($nombreZip)) {
    exit("El ZIP no se ha creado");
}

// Limpiar cualquier salida anterior
if (ob_get_level()) {
    ob_end_clean();
}

header('Content-Type: application/zip');
header('Content-Disposition: attachment; filename="archivo_'.$archivo.'.zip"');
header('Content-Length: ' . filesize($nombreZip));
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');

readfile($nombreZip);

unlink($nombreZip);

exit;

?>