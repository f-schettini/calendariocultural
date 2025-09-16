<?php
// Script para verificar el estado de la subida de archivos

echo "<h2>Debug de subida de archivos</h2>";

// Verificar directorio uploads
$uploadBase = __DIR__ . '/uploads/';
echo "<h3>Directorio base uploads:</h3>";
echo "Ruta: " . $uploadBase . "<br>";
echo "Existe: " . (is_dir($uploadBase) ? 'SI' : 'NO') . "<br>";
echo "Escribible: " . (is_writable($uploadBase) ? 'SI' : 'NO') . "<br>";

// Verificar subdirectorios
$folders = ['eventos', 'centros', 'noticias'];
foreach ($folders as $folder) {
    $folderPath = $uploadBase . $folder . '/';
    echo "<h4>Carpeta $folder:</h4>";
    echo "Ruta: " . $folderPath . "<br>";
    echo "Existe: " . (is_dir($folderPath) ? 'SI' : 'NO') . "<br>";
    echo "Escribible: " . (is_writable($folderPath) ? 'SI' : 'NO') . "<br>";
    
    if (is_dir($folderPath)) {
        $files = scandir($folderPath);
        echo "Archivos: " . count($files) - 2 . "<br>";
        foreach ($files as $file) {
            if ($file != '.' && $file != '..') {
                echo "- $file<br>";
            }
        }
    }
    echo "<hr>";
}

// Verificar configuración PHP
echo "<h3>Configuración PHP:</h3>";
echo "upload_max_filesize: " . ini_get('upload_max_filesize') . "<br>";
echo "post_max_size: " . ini_get('post_max_size') . "<br>";
echo "max_file_uploads: " . ini_get('max_file_uploads') . "<br>";
echo "file_uploads: " . (ini_get('file_uploads') ? 'Habilitado' : 'Deshabilitado') . "<br>";
?>