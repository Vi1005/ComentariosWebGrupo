
<?php
date_default_timezone_set('America/Santo_Domingo');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$nombre = $_POST['nombre'] ?? '';
$comentario = $_POST['comentario'] ?? '';

if (!is_string($nombre) || !is_string($comentario)) {
    http_response_code(400);
    exit('Datos incorrectos.');
}

$nombre = trim($nombre);
$comentario = trim($comentario);

if (strlen($nombre) < 2 || strlen($nombre) > 60 ||
    strlen($comentario) < 3 || strlen($comentario) > 1000) {
    http_response_code(422);
    exit('Verifica el nombre y el comentario.');
}

$ruta = __DIR__ . '/../storage/comentarios.json';
$fp = fopen($ruta, 'c+');

if ($fp === false) {
    http_response_code(500);
    exit('No se pudo abrir el archivo de datos.');
}

if (!flock($fp, LOCK_EX)) {
    fclose($fp);
    http_response_code(500);
    exit('No se pudo bloquear el archivo.');
}

rewind($fp);
$texto = stream_get_contents($fp);

$lista = json_decode(
    $texto === false || trim($texto) === '' ? '[]' : $texto,
    true
);

if (!is_array($lista)) {
    flock($fp, LOCK_UN);
    fclose($fp);
    http_response_code(500);
    exit('El JSON de comentarios no es valido.');
}

array_unshift($lista, [
    'nombre' => $nombre,
    'comentario' => $comentario,
    'fecha' => date('d/m/Y H:i:s')
]);

$json = json_encode(
    $lista,
    JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT
);

if ($json === false) {
    flock($fp, LOCK_UN);
    fclose($fp);
    http_response_code(500);
    exit('No se pudo procesar el comentario.');
}

rewind($fp);
ftruncate($fp, 0);
$bytes = fwrite($fp, $json);
fflush($fp);
flock($fp, LOCK_UN);
fclose($fp);

if ($bytes === false || $bytes !== strlen($json)) {
    http_response_code(500);
    exit('No se pudo guardar el comentario completo.');
}

header('Location: index.php?enviado=1', true, 303);
exit;
