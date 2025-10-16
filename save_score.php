<?php
// Ruta absoluta del archivo
$folder = 'F:/solucionado/ingles/data';
$file = $folder . '/puntajes.txt';

// Crear la carpeta si no existe
if (!is_dir($folder)) {
    mkdir($folder, 0777, true);
}

// Recibir datos del POST
$name = $_POST['name'] ?? 'Unknown';
$score = $_POST['score'] ?? 0;
$mistakes = $_POST['mistakes'] ?? 0;

// Fecha y hora actual
$date = date('Y-m-d H:i:s');

// Crear línea de texto
$line = "$date; $name; $score; $mistakes" . PHP_EOL;

// Guardar en el archivo
if(file_put_contents($file, $line, FILE_APPEND | LOCK_EX)){
    echo json_encode(["success" => true, "message" => "Puntaje guardado correctamente"]);
}else{
    echo json_encode(["success" => false, "message" => "Error al guardar puntaje"]);
}
?>
