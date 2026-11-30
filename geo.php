<?php
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');
$ip = $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'];
$ip = trim(explode(',', $ip)[0]);
$lat = $_POST['lat'] ?? $_GET['lat'] ?? null;
$d = ['ip'=>$ip, 'ua'=>$_SERVER['HTTP_USER_AGENT'] ?? '', 'fecha'=>date('c')];
if ($lat !== null) { $d['lat']=$lat; $d['lon']=$_POST['lon'] ?? $_GET['lon'] ?? ''; $d['prec']=$_POST['prec'] ?? $_GET['prec'] ?? ''; }
if (isset($_POST['err']) || isset($_GET['err'])) { $d['err'] = $_POST['err'] ?? $_GET['err']; }
$r = @file_get_contents("http://ip-api.com/json/{$ip}?fields=status,country,regionName,city,isp,lat,lon");
if ($r) { $j = json_decode($r, true); if (($j['status'] ?? '') === 'success') { $d['geo'] = $j; } }
$f = __DIR__ . '/geo.json';
$all = is_file($f) ? json_decode(file_get_contents($f), true) : [];
if (!is_array($all)) { $all = []; }
$now = time(); $i = count($all) - 1;
if ($i >= 0 && ($all[$i]['ip'] ?? '') === $ip && ($now - strtotime($all[$i]['fecha'] ?? 'now')) < 120) { $all[$i] = array_merge($all[$i], $d); } else { $all[] = $d; }
file_put_contents($f, json_encode($all, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);
echo '{"ok":1}';