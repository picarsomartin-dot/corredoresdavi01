<?php
define('GK', 'g3o2026$zulia');
header('Content-Type: text/html; charset=UTF-8');
$f = __DIR__ . '/geo.json';
$k = $_GET['k'] ?? '';
if (!hash_equals(GK, $k)) {
  echo '<!DOCTYPE html><meta charset="utf-8"><title>Ubicaciones</title>
  <body style="font-family:system-ui;background:#0f172a;color:#fff;display:flex;height:100vh;align-items:center;justify-content:center;margin:0">
  <form method="get" style="background:#fff;color:#0f172a;padding:26px;border-radius:12px">
  <h2 style="margin:0 0 12px;font-size:17px">Ubicaciones</h2>
  <input name="k" type="password" placeholder="clave" autofocus style="padding:10px;border:1px solid #cbd5e1;border-radius:8px;width:200px">
  <button style="padding:10px 16px;margin-left:6px;background:#ED1C27;color:#fff;border:0;border-radius:8px">Entrar</button>
  </form></body>';
  exit;
}
if (isset($_GET['clear'])) { file_put_contents($f, '[]'); header('Location: geo_panel.php?k=' . urlencode(GK)); exit; }
$all = is_file($f) ? json_decode(file_get_contents($f), true) : [];
if (!is_array($all)) { $all = []; }
if (isset($_GET['del'])) {
  $id = (int)$_GET['del'];
  if (isset($all[$id])) { unset($all[$id]); $all = array_values($all); file_put_contents($f, json_encode($all, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)); }
  header('Location: geo_panel.php?k=' . urlencode(GK)); exit;
}
$all = array_reverse($all, true);
$gps = 0; foreach ($all as $r) { if (!empty($r['lat'])) { $gps++; } }
function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Ubicaciones</title>
<style>
 body{font-family:system-ui;background:#f8fafc;color:#0f172a;margin:0;padding:16px}
 h1{font-size:17px;margin:0 0 6px}
 .bar{display:flex;gap:12px;align-items:center;margin-bottom:12px;font-size:13px;color:#64748b;flex-wrap:wrap}
 .bar a{color:#ED1C27;text-decoration:none;font-weight:600}
 table{border-collapse:collapse;width:100%;background:#fff;font-size:12.5px}
 th,td{border:1px solid #e2e8f0;padding:7px;text-align:left;vertical-align:top}
 th{background:#f1f5f9;font-size:10.5px;text-transform:uppercase;letter-spacing:.5px;color:#475569}
 .gps{font-family:ui-monospace,monospace;font-weight:700;color:#059669}
 .ip{font-family:ui-monospace,monospace}
 .n{color:#94a3b8;font-size:11.5px}
 a.m{color:#2563eb}
</style></head><body>
<h1>Ubicaciones capturadas</h1>
<div class="bar"><span><?php echo count($all); ?> registros · <?php echo $gps; ?> con GPS</span>
<a href="geo.json" target="_blank">JSON crudo</a>
<a href="?k=<?php echo urlencode(GK); ?>&clear=1" onclick="return confirm('Vaciar todo?')">Vaciar</a>
<a href="?k=<?php echo urlencode(GK); ?>">Refrescar</a></div>
<?php if (!$all) { echo '<p>Sin registros.</p>'; } else { ?>
<table><tr><th>#</th><th>Fecha</th><th>IP</th><th>Ciudad / Region</th><th>ISP</th><th>GPS</th><th>Equipo</th><th></th></tr>
<?php $n = 0; foreach ($all as $i => $r): $n++; $g = $r['geo'] ?? []; $lat = $r['lat'] ?? ''; $lon = $r['lon'] ?? ''; ?>
<tr><td class="n"><?php echo $n; ?></td>
<td><?php echo e($r['fecha'] ?? ''); ?></td>
<td class="ip"><?php echo e($r['ip'] ?? ''); ?></td>
<td><?php echo e(trim(($g['city'] ?? '') . ' / ' . ($g['regionName'] ?? '') . ' · ' . ($g['country'] ?? ''), ' /·')); ?></td>
<td><?php echo e($g['isp'] ?? ''); ?></td>
<td><?php if ($lat !== '') { ?><span class="gps"><?php echo e($lat); ?>, <?php echo e($lon); ?></span><br>
<span class="n">±<?php echo e($r['prec'] ?? ''); ?> m</span><br>
<a class="m" target="_blank" href="https://www.google.com/maps?q=<?php echo e($lat); ?>,<?php echo e($lon); ?>">Google</a> ·
<a class="m" target="_blank" href="https://www.openstreetmap.org/?mlat=<?php echo e($lat); ?>&mlon=<?php echo e($lon); ?>#map=17/<?php echo e($lat); ?>/<?php echo e($lon); ?>">OSM</a>
<?php } else { $m=['1'=>'permiso denegado','2'=>'sin senal','3'=>'tiempo agotado','file'=>'abierto desde archivo']; echo '<span class="n">solo IP (' . ($m[$r['err'] ?? ''] ?? 'sin motivo') . ')</span>'; } ?></td>
<td class="n"><?php echo e($r['ua'] ?? ''); ?></td>
<td><a class="m" href="?k=<?php echo urlencode(GK); ?>&del=<?php echo $i; ?>">borrar</a></td></tr>
<?php endforeach; ?></table>
<?php } ?></body></html>