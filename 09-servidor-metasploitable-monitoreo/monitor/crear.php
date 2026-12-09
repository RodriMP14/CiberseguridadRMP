<?php
require 'config.php';
header('Content-Type: application/json; charset=utf-8');
function resp($ok, $msg) { echo json_encode(array('ok' => $ok, 'msg' => $msg)); exit; }

if (!isset($_SERVER['REQUEST_METHOD']) || $_SERVER['REQUEST_METHOD'] != 'POST') resp(false, 'Metodo no permitido');
$u = isset($_POST['usuario'])  ? trim($_POST['usuario']) : '';
$p = isset($_POST['password']) ? $_POST['password'] : '';
$c = isset($_POST['clave'])    ? $_POST['clave'] : '';

if ($c !== CLAVE_PANEL) { sleep(1); resp(false, 'Clave del panel incorrecta'); }
if (!preg_match('/^[a-z_][a-z0-9_-]{0,30}$/', $u)) resp(false, 'Nombre invalido: usa minusculas, numeros, _ o - (empieza con letra)');
if (strlen($p) < 4 || strpos($p, ':') !== false || preg_match('/[\r\n]/', $p)) resp(false, 'Contrasena invalida: minimo 4 caracteres y sin ":"');

$desc = array(0 => array('pipe', 'r'), 1 => array('pipe', 'w'), 2 => array('pipe', 'w'));
$proc = proc_open('sudo /usr/local/sbin/crear_usuario.sh ' . escapeshellarg($u), $desc, $pipes);
if (!is_resource($proc)) resp(false, 'No se pudo ejecutar el script de creacion');
fwrite($pipes[0], $p . "\n"); fclose($pipes[0]);
$out = stream_get_contents($pipes[1]) . stream_get_contents($pipes[2]);
fclose($pipes[1]); fclose($pipes[2]);
$rc = proc_close($proc);
if ($rc == 0) resp(true, "Usuario '$u' creado correctamente");
resp(false, trim($out) != '' ? trim($out) : 'Error desconocido (revisa sudoers)');
?>
