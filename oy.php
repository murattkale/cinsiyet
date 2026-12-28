<?php
// Oyları aynı klasördeki oylar.json.php dosyasına JSON olarak yazar. Dış servis kullanmaz.
// Dosyanın ilk satırı yüzünden veriler tarayıcıdan doğrudan açılamaz.
const DOSYA = __DIR__ . '/oylar.json.php';
const KORUMA = "<?php exit; ?>\n";

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function cevap($o, $kod = 200) {
  http_response_code($kod);
  echo json_encode($o, JSON_UNESCAPED_UNICODE);
  exit;
}
function temiz($s, $en) {
  $s = is_string($s) ? trim(preg_replace('/[\s\p{C}]+/u', ' ', $s) ?? '') : '';
  return preg_match('/^.{0,' . $en . '}/u', $s, $m) ? trim($m[0]) : '';
}
// "Ayşe YILMAZ" ile "ayse yilmaz" aynı kişi sayılır.
function sade($s) {
  return strtolower(strtr($s, ['Ç'=>'c','ç'=>'c','Ğ'=>'g','ğ'=>'g','İ'=>'i','ı'=>'i','Ö'=>'o','ö'=>'o','Ş'=>'s','ş'=>'s','Ü'=>'u','ü'=>'u','Â'=>'a','â'=>'a','Î'=>'i','î'=>'i','Û'=>'u','û'=>'u']));
}

$cerez = $_COOKIE['oy_cihaz'] ?? '';
$cihaz = is_string($cerez) && preg_match('/^[0-9a-f]{32}$/', $cerez) ? $cerez : '';
$yaz = $_SERVER['REQUEST_METHOD'] === 'POST';

$f = @fopen(DOSYA, 'c+');
if (!$f || !flock($f, $yaz ? LOCK_EX : LOCK_SH)) cevap(['hata' => 'dosya'], 500);
$ham = stream_get_contents($f);
$veri = $ham === '' ? ['oylar' => [], 'ip' => []] : json_decode(substr($ham, strlen(KORUMA)), true);
// Dosya bozuksa üzerine yazma.
if (!is_array($veri) || !isset($veri['oylar'])) cevap(['hata' => 'dosya'], 500);

function durum($veri, $cihaz) {
  $benim = $cihaz === '' ? '' : hash('sha256', $cihaz);
  $verdi = false;
  $liste = [];
  foreach ($veri['oylar'] as $o) {
    if ($o['cihaz'] === $benim) $verdi = true;
    $liste[] = ['pick' => $o['pick'], 'name' => $o['name'], 'fikir' => $o['fikir']];
  }
  return ['oylar' => $liste, 'verdi' => $verdi];
}

if ($yaz) {
  $g = json_decode(file_get_contents('php://input', false, null, 0, 4000), true);
  $ad = temiz($g['name'] ?? '', 60);
  $fikir = temiz($g['fikir'] ?? '', 100);
  $pick = $g['pick'] ?? '';
  if (!in_array($pick, ['kiz', 'erkek'], true)) cevap(['hata' => 'secim'], 400);
  if (!preg_match('/^\p{L}[\p{L}.\'’-]*( [\p{L}.\'’-]+)* \p{L}[\p{L}.\'’-]+$/u', $ad)) cevap(['hata' => 'ad'], 400);
  if (durum($veri, $cihaz)['verdi']) cevap(['hata' => 'cihaz'] + durum($veri, $cihaz), 409);
  foreach ($veri['oylar'] as $o) if (sade($o['name']) === sade($ad)) cevap(['hata' => 'isim'], 409);
  if (count($veri['oylar']) >= 2000) cevap(['hata' => 'dolu'], 409);

  // IP tek başına engel değil: aynı evdeki ya da aynı mobil ağdaki kişiler IP paylaşır.
  // Yalnızca seri oy basmayı yavaşlatır: 10 dakikada bir IP'den en çok 20 oy.
  $simdi = time();
  $ip = hash('sha256', 'oy' . ($_SERVER['REMOTE_ADDR'] ?? ''));
  $veri['ip'] = array_values(array_filter($veri['ip'] ?? [], fn($x) => $x[1] > $simdi - 600));
  if (count(array_filter($veri['ip'], fn($x) => $x[0] === $ip)) >= 20) cevap(['hata' => 'yavas'], 429);
  $veri['ip'][] = [$ip, $simdi];

  if ($cihaz === '') $cihaz = bin2hex(random_bytes(16));
  $veri['oylar'][] = ['pick' => $pick, 'name' => $ad, 'fikir' => $fikir, 'cihaz' => hash('sha256', $cihaz), 't' => $simdi];
  $yeni = KORUMA . json_encode($veri, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
  rewind($f);
  if (fwrite($f, $yeni) !== strlen($yeni) || !ftruncate($f, strlen($yeni)) || !fflush($f)) cevap(['hata' => 'dosya'], 500);
  setcookie('oy_cihaz', $cihaz, ['expires' => $simdi + 31536000, 'path' => '/', 'httponly' => true, 'samesite' => 'Lax', 'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off']);
}
cevap(durum($veri, $cihaz));
