<?php

$carpeta = __DIR__ . "/tabla3";
$zipFile = __DIR__ . "/tabla3.zip";

$zip = new ZipArchive();

if ($zip->open($zipFile, ZipArchive::CREATE | ZipArchive::OVERWRITE) === TRUE) {

    $archivos = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($carpeta),
        RecursiveIteratorIterator::LEAVES_ONLY
    );

    foreach ($archivos as $archivo) {

        if (!$archivo->isDir()) {

            $rutaCompleta = $archivo->getRealPath();

            $rutaRelativa = substr(
                $rutaCompleta,
                strlen($carpeta) + 1
            );

            $zip->addFile($rutaCompleta, $rutaRelativa);
        }
    }

    $zip->close();

    // Descargar el ZIP
    header('Content-Type: application/zip');
    header('Content-Disposition: attachment; filename="mi_carpeta.zip"');
    header('Content-Length: ' . filesize($zipFile));

    readfile($zipFile);

    // Eliminar el ZIP después de enviarlo
    unlink($zipFile);

    exit;
}

echo "Error: no se pudo crear el archivo ZIP.";