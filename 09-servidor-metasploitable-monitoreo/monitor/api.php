<?php
// API del panel. Compatible con PHP 5.2 (Metasploitable 2) y versiones nuevas.
require 'config.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-cache, must-revalidate');

function limpiar($s) { return preg_replace('/[^\x20-\x7E]/', '?', (string)$s); }

function ts_syslog($fecha) {
    // "Nov 24 15:10:01" -> timestamp (syslog no guarda el ano)
    $t = strtotime($fecha);
    if ($t === false || $t == -1) return 0;
    if ($t > time() + 86400) $t = strtotime($fecha . ' ' . (date('Y') - 1));
    return $t;
}

function cmp_ip($a, $b) {
    $x = $a['ok'] + $a['fail'] + $a['web'];
    $y = $b['ok'] + $b['fail'] + $b['web'];
    if ($x == $y) return $b['ultimo_ts'] - $a['ultimo_ts'];
    return $y - $x;
}
function cmp_ev($a, $b) { return $a['ts'] - $b['ts']; }

// ---------- Interfaces del servidor ----------
function interfaces() {
    global $NOMBRES_IF;
    $res = array();
    $out = (string)shell_exec('/sbin/ifconfig 2>/dev/null');
    $bloques = preg_split('/\n(?=\S)/', $out);
    foreach ($bloques as $b) {
        if (!preg_match('/^(\S+)/', $b, $m)) continue;
        $nom = $m[1];
        if ($nom == 'lo') continue;
        $ip = ''; $mask = ''; $mac = '';
        if (preg_match('/inet addr:(\S+)/', $b, $m2)) $ip = $m2[1];
        elseif (preg_match('/inet (\d+\.\d+\.\d+\.\d+)/', $b, $m2)) $ip = $m2[1];
        if (preg_match('/Mask:(\S+)/', $b, $m3)) $mask = $m3[1];
        elseif (preg_match('/netmask (\S+)/', $b, $m3)) $mask = $m3[1];
        if (preg_match('/HWaddr (\S+)/i', $b, $m4)) $mac = $m4[1];
        elseif (preg_match('/ether (\S+)/', $b, $m4)) $mac = $m4[1];
        $rx = 0; $tx = 0;
        if (preg_match('/RX bytes:(\d+)/', $b, $m5)) $rx = $m5[1] + 0;
        if (preg_match('/TX bytes:(\d+)/', $b, $m6)) $tx = $m6[1] + 0;
        $modo = 'estatica';
        $cfg = @file_get_contents('/etc/network/interfaces');
        if ($cfg && preg_match('/iface\s+' . preg_quote($nom, '/') . '\s+inet\s+dhcp/', $cfg)) $modo = 'DHCP';
        $res[] = array(
            'nombre' => $nom,
            'desc' => isset($NOMBRES_IF[$nom]) ? $NOMBRES_IF[$nom] : 'Interfaz',
            'ip' => $ip, 'mask' => $mask, 'mac' => $mac, 'modo' => $modo,
            'activa' => ($ip != '' && strpos($b, 'UP') !== false),
            'rx' => $rx, 'tx' => $tx
        );
    }
    return $res;
}

function red_de_ip($ip, $ifs) {
    if ($ip == '127.0.0.1' || $ip == '::1') return 'Local (este servidor)';
    $l = ip2long($ip);
    if ($l === false || $l == -1) return 'Desconocida';
    foreach ($ifs as $i) {
        if ($i['ip'] == '' || $i['mask'] == '') continue;
        $m = ip2long($i['mask']);
        if (($l & $m) == (ip2long($i['ip']) & $m)) return $i['nombre'] . ' - ' . $i['desc'];
    }
    return 'Externa / otra red';
}

// ---------- Leer auth.log ----------
$eventos = array();
$leidos = array();
foreach ($LOGS_AUTH as $f) {
    if (!is_readable($f)) continue;
    $leidos[] = $f;
    $fh = fopen($f, 'r');
    while (($l = fgets($fh)) !== false) {
        $fecha = substr($l, 0, 15);
        $ev = null;
        if (preg_match('/sshd\[\d+\]: Accepted (\S+) for (\S+) from (\S+)/', $l, $m)) {
            $ev = array('tipo' => 'ok', 'servicio' => 'SSH', 'usuario' => $m[2], 'ip' => $m[3], 'detalle' => 'Inicio de sesion correcto (' . $m[1] . ')');
        } elseif (preg_match('/sshd\[\d+\]: Failed (\S+) for (invalid user )?(\S+) from (\S+)/', $l, $m)) {
            $ev = array('tipo' => 'fail', 'servicio' => 'SSH', 'usuario' => $m[3], 'ip' => $m[4], 'detalle' => ($m[2] ? 'Usuario inexistente' : 'Contrasena incorrecta'));
        } elseif (preg_match('/login\[\d+\]: FAILED LOGIN \(\d+\) on .{1,20}? from .(\S+?). for .(\S+?).,/i', $l, $m)) {
            $ev = array('tipo' => 'fail', 'servicio' => 'Telnet', 'usuario' => $m[2], 'ip' => $m[1], 'detalle' => 'Login fallido');
        } elseif (preg_match('/sudo:\s+(\S+) : .*COMMAND=(.*)$/', $l, $m)) {
            $ev = array('tipo' => 'info', 'servicio' => 'sudo', 'usuario' => $m[1], 'ip' => '', 'detalle' => 'Ejecuto: ' . trim($m[2]));
        } elseif (preg_match('/sudo:\s+(\S+) : .*incorrect password/', $l, $m)) {
            $ev = array('tipo' => 'warn', 'servicio' => 'sudo', 'usuario' => $m[1], 'ip' => '', 'detalle' => 'Contrasena de sudo incorrecta');
        } elseif (preg_match('/su\[\d+\]: (Successful|FAILED) su for (\S+) by (\S+)/', $l, $m)) {
            $ev = array('tipo' => ($m[1] == 'FAILED' ? 'warn' : 'info'), 'servicio' => 'su', 'usuario' => $m[3], 'ip' => '', 'detalle' => ($m[1] == 'FAILED' ? 'Fallo su a ' : 'Cambio a usuario ') . $m[2]);
        } elseif (preg_match('/useradd\[\d+\]: new user: name=([^,]+)/', $l, $m)) {
            $ev = array('tipo' => 'info', 'servicio' => 'usuarios', 'usuario' => $m[1], 'ip' => '', 'detalle' => 'Usuario creado');
        } elseif (preg_match('/sshd\[\d+\]: Received disconnect from (\S+)/', $l, $m)) {
            $ev = array('tipo' => 'neutral', 'servicio' => 'SSH', 'usuario' => '', 'ip' => rtrim($m[1], ':'), 'detalle' => 'Desconexion');
        }
        if ($ev === null) continue;
        $ev['fecha'] = $fecha;
        $ev['ts'] = ts_syslog($fecha);
        $ev['usuario'] = limpiar($ev['usuario']);
        $ev['ip'] = limpiar($ev['ip']);
        $ev['detalle'] = limpiar(substr($ev['detalle'], 0, 140));
        $eventos[] = $ev;
    }
    fclose($fh);
}

// ---------- Leer log de Apache (ultimos ~400 KB) ----------
$web_legible = false;
if (is_readable($LOG_WEB)) {
    $web_legible = true;
    $fh = fopen($LOG_WEB, 'r');
    $tam = filesize($LOG_WEB);
    if ($tam > 400000) { fseek($fh, $tam - 400000); fgets($fh); }
    while (($l = fgets($fh)) !== false) {
        if (!preg_match('/^(\S+) \S+ \S+ \[([^\]]+)\] "(\S+) (\S+)[^"]*" (\d{3})/', $l, $m)) continue;
        if (strpos($m[4], '/monitor/') === 0 && strpos($m[4], '/monitor/crear.php') !== 0) continue; // no contar el propio panel
        $t = strtotime(str_replace('/', ' ', preg_replace('/:/', ' ', $m[2], 1)));
        if (!$t || $t == -1) $t = 0;
        $eventos[] = array(
            'tipo' => ($m[5] >= 400 ? 'warn' : 'web'), 'servicio' => 'Web',
            'usuario' => '', 'ip' => limpiar($m[1]),
            'detalle' => limpiar(substr($m[3] . ' ' . $m[4], 0, 110)) . ' -> ' . $m[5],
            'fecha' => date('M d H:i:s', $t), 'ts' => $t
        );
    }
    fclose($fh);
}

usort($eventos, 'cmp_ev');
$ifs = interfaces();

// ---------- Detalle de una IP ----------
if (isset($_GET['ip'])) {
    $ip = limpiar($_GET['ip']);
    $evs = array(); $usuarios = array(); $serv = array();
    $ok = 0; $fail = 0; $web = 0; $primero = ''; $ultimo = '';
    foreach ($eventos as $e) {
        if ($e['ip'] !== $ip) continue;
        $evs[] = $e;
        if ($primero == '') $primero = $e['fecha'];
        $ultimo = $e['fecha'];
        if ($e['tipo'] == 'ok') $ok++;
        if ($e['tipo'] == 'fail') $fail++;
        if ($e['servicio'] == 'Web') $web++;
        if ($e['usuario'] != '') $usuarios[$e['usuario']] = isset($usuarios[$e['usuario']]) ? $usuarios[$e['usuario']] + 1 : 1;
        $serv[$e['servicio']] = isset($serv[$e['servicio']]) ? $serv[$e['servicio']] + 1 : 1;
    }
    arsort($usuarios);
    $host = @gethostbyaddr($ip);
    echo json_encode(array(
        'ip' => $ip, 'host' => ($host && $host != $ip) ? $host : 'Sin nombre (no resuelve)',
        'red' => red_de_ip($ip, $ifs),
        'ok' => $ok, 'fail' => $fail, 'web' => $web,
        'primero' => $primero, 'ultimo' => $ultimo,
        'usuarios' => $usuarios, 'servicios' => $serv,
        'eventos' => array_reverse(array_slice($evs, -200))
    ));
    exit;
}

// ---------- Resumen por IP ----------
$ips = array(); $tot_ok = 0; $tot_fail = 0; $tot_web = 0;
$ahora = time();
$serie = array(); // intentos por minuto, ultimos 60 min
for ($i = 59; $i >= 0; $i--) $serie[] = array('t' => date('H:i', $ahora - $i * 60), 'ok' => 0, 'fail' => 0, 'web' => 0);

foreach ($eventos as $e) {
    if ($e['tipo'] == 'ok') $tot_ok++;
    if ($e['tipo'] == 'fail') $tot_fail++;
    if ($e['servicio'] == 'Web') $tot_web++;
    $min = floor(($ahora - $e['ts']) / 60);
    if ($e['ts'] > 0 && $min >= 0 && $min < 60) {
        $k = 59 - $min;
        if ($e['tipo'] == 'ok') $serie[$k]['ok']++;
        elseif ($e['tipo'] == 'fail') $serie[$k]['fail']++;
        elseif ($e['servicio'] == 'Web') $serie[$k]['web']++;
    }
    $ip = $e['ip'];
    if ($ip == '' || ($e['tipo'] != 'ok' && $e['tipo'] != 'fail' && $e['servicio'] != 'Web')) continue;
    if (!isset($ips[$ip])) $ips[$ip] = array('ip' => $ip, 'ok' => 0, 'fail' => 0, 'web' => 0, 'primero' => $e['fecha'], 'ultimo' => '', 'ultimo_ts' => 0, 'usuarios' => array(), 'servicios' => array());
    if ($e['tipo'] == 'ok') $ips[$ip]['ok']++;
    elseif ($e['tipo'] == 'fail') $ips[$ip]['fail']++;
    if ($e['servicio'] == 'Web') $ips[$ip]['web']++;
    $ips[$ip]['ultimo'] = $e['fecha'];
    $ips[$ip]['ultimo_ts'] = $e['ts'];
    if ($e['usuario'] != '') $ips[$ip]['usuarios'][$e['usuario']] = 1;
    $ips[$ip]['servicios'][$e['servicio']] = 1;
}
$lista = array();
foreach ($ips as $v) {
    $v['usuarios'] = implode(', ', array_slice(array_keys($v['usuarios']), 0, 8));
    $v['servicios'] = implode(', ', array_keys($v['servicios']));
    $v['red'] = red_de_ip($v['ip'], $ifs);
    if ($v['fail'] >= 5 && $v['ok'] > 0) $v['riesgo'] = 'critico';
    elseif ($v['fail'] >= 20) $v['riesgo'] = 'alto';
    elseif ($v['fail'] >= 5) $v['riesgo'] = 'medio';
    else $v['riesgo'] = 'bajo';
    $lista[] = $v;
}
usort($lista, 'cmp_ip');

// ---------- Conexiones activas ----------
$conex = array();
$ns = (string)shell_exec('netstat -tn 2>/dev/null');
$nombres_puerto = array('22' => 'SSH', '23' => 'Telnet', '80' => 'HTTP', '21' => 'FTP', '3306' => 'MySQL', '445' => 'SMB', '5432' => 'PostgreSQL');
foreach (explode("\n", $ns) as $l) {
    if (strpos($l, 'ESTABLISHED') === false) continue;
    $p = preg_split('/\s+/', trim($l));
    if (count($p) < 6) continue;
    $puerto = substr(strrchr($p[3], ':'), 1);
    $remota = $p[4];
    $rip = substr($remota, 0, strrpos($remota, ':'));
    if (!isset($nombres_puerto[$puerto]) || $rip == '127.0.0.1') continue;
    $conex[] = array('servicio' => $nombres_puerto[$puerto], 'local' => $p[3], 'remota' => $remota, 'ip' => $rip);
}

// ---------- Sesiones (who) ----------
$sesiones = array();
foreach (explode("\n", trim((string)shell_exec('who 2>/dev/null'))) as $l) {
    if (trim($l) == '') continue;
    if (preg_match('/^(\S+)\s+(\S+)\s+(.+?)(?:\s+\((.*)\))?$/', trim($l), $m))
        $sesiones[] = array('usuario' => $m[1], 'tty' => $m[2], 'desde' => isset($m[4]) && $m[4] != '' ? $m[4] : 'consola', 'hora' => $m[3]);
}

// ---------- Usuarios del sistema ----------
$ultimos = array();
foreach (explode("\n", (string)shell_exec('lastlog 2>/dev/null')) as $l) {
    if (preg_match('/^(\S+)\s+.*\*\*.*\*\*/', $l, $m)) $ultimos[$m[1]] = 'Nunca';
    elseif (preg_match('/^(\S+)\s+\S+\s+(?:(\S+)\s+)?(\w{3} \w{3}\s+\d+ [\d:]+ .*)$/', $l, $m)) $ultimos[$m[1]] = trim($m[3]) . ($m[2] != '' ? ' desde ' . $m[2] : '');
}
$usuarios = array();
foreach (file('/etc/passwd') as $l) {
    $c = explode(':', trim($l));
    if (count($c) < 7 || $c[2] < 1000 || $c[2] >= 65534) continue;
    $usuarios[] = array('nombre' => $c[0], 'uid' => $c[2], 'home' => $c[5], 'shell' => $c[6],
        'ultimo' => isset($ultimos[$c[0]]) ? $ultimos[$c[0]] : '-');
}

// ---------- Sistema ----------
$up = @file_get_contents('/proc/uptime');
$up = $up ? floor((float)$up) : 0;
$load = @file_get_contents('/proc/loadavg');
$load = $load ? implode(' ', array_slice(explode(' ', $load), 0, 3)) : '-';
$mem = @file_get_contents('/proc/meminfo');
$mt = 0; $mf = 0;
if ($mem) {
    if (preg_match('/MemTotal:\s+(\d+)/', $mem, $m)) $mt = $m[1];
    $libre = 0;
    if (preg_match('/MemFree:\s+(\d+)/', $mem, $m)) $libre += $m[1];
    if (preg_match('/Buffers:\s+(\d+)/', $mem, $m)) $libre += $m[1];
    if (preg_match('/^Cached:\s+(\d+)/m', $mem, $m)) $libre += $m[1];
    $mf = $libre;
}

$feed = array_reverse(array_slice($eventos, -150));

echo json_encode(array(
    'hora' => date('Y-m-d H:i:s'),
    'host' => php_uname('n'),
    'kernel' => php_uname('r'),
    'uptime' => $up, 'load' => $load,
    'mem_total' => $mt, 'mem_usada' => max(0, $mt - $mf),
    'logs_auth' => $leidos, 'log_web' => $web_legible,
    'total_ok' => $tot_ok, 'total_fail' => $tot_fail, 'total_web' => $tot_web,
    'total_ips' => count($lista),
    'ips' => $lista,
    'serie' => $serie,
    'eventos' => $feed,
    'conexiones' => $conex,
    'sesiones' => $sesiones,
    'usuarios' => $usuarios,
    'interfaces' => $ifs
));
?>
