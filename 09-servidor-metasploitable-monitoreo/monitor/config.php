<?php
// ===== Configuracion del panel =====
define('CLAVE_PANEL', '__CLAVE__');

// Logs que se analizan (los que no existan o no se puedan leer se ignoran)
$LOGS_AUTH = array('/var/log/auth.log.1', '/var/log/auth.log.0', '/var/log/auth.log');
$LOG_WEB   = '/var/log/apache2/access.log';

// Nombre amigable de cada interfaz (segun el diagrama de la practica)
$NOMBRES_IF = array(
    'eth0' => 'Adaptador puente (DHCP) - red de Kali',
    'eth1' => 'Adaptador puente (IP fija .50)',
    'eth2' => 'Adaptador puente (IP fija .51)',
);

ini_set('display_errors', '0');
if (function_exists('date_default_timezone_set')) {
    @date_default_timezone_set(@date_default_timezone_get());
}
?>
