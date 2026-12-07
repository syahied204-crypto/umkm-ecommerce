<?php
session_start(); date_default_timezone_set('Asia/Jakarta');
$pdo = new PDO('mysql:host=localhost;dbname=umkm;charset=utf8mb4', 'root', '', [
  PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
const STATUS = ['Baru', 'Dibayar', 'Dikirim', 'Selesai', 'Dibatalkan'];
function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function rp($n) { return 'Rp ' . number_format((float)$n, 0, ',', '.'); }
function user() { return $_SESSION['u'] ?? null; }
function cart() { return $_SESSION['cart'] ?? []; }
function need(...$roles) {
  if (!user()) { header('Location: login.php'); exit; }
  if ($roles && !in_array(user()['role'], $roles)) { http_response_code(403); exit('Akses ditolak'); }
}
function csrf() { return $_SESSION['t'] ??= bin2hex(random_bytes(16)); }
function chk() { if (!hash_equals(csrf(), $_POST['t'] ?? '')) { http_response_code(400); exit('Token tidak valid'); } }
function card($p) {
  return '<a class="card" href="product.php?id=' . (int)$p['id'] . '"><div class="img">' . e($p['emoji']) . '</div><b>' . e($p['name'])
    . '</b><small>' . e($p['category']) . '</small><span>' . rp($p['price']) . ($p['stock'] > 0 ? '' : ' · Habis') . '</span></a>';
}
/* Rekomendasi berbasis histori pembelian (item-based collaborative filtering sederhana):
   - $pid  : produk lain yang sering dibeli bersamaan dengan produk ini (co-purchase)
   - $uid  : produk yang dibeli pelanggan lain yang membeli produk yang sama dengan user ini
   - sisa slot diisi produk terlaris (fallback / cold start) */
function rec($uid = 0, $pid = 0, $n = 4) {
  global $pdo; $out = []; $skip = [(int)$pid];
  if ($uid && !$pid) { $b = $pdo->prepare('SELECT DISTINCT i.product_id FROM order_items i JOIN orders x ON x.id=i.order_id WHERE x.user_id=?'); $b->execute([$uid]); foreach ($b->fetchAll(PDO::FETCH_COLUMN) as $x) $skip[] = (int)$x; }
  if ($pid || $uid) {
    $own = 'SELECT i.product_id FROM order_items i JOIN orders x ON x.id=i.order_id WHERE x.user_id=?';
    $w = $pid ? 'a.product_id=?' : "a.product_id IN ($own) AND b.product_id NOT IN ($own)";
    $s = $pdo->prepare("SELECT p.*,COUNT(*) c FROM order_items a JOIN order_items b ON a.order_id=b.order_id AND b.product_id<>a.product_id
      JOIN orders o ON o.id=a.order_id JOIN products p ON p.id=b.product_id
      WHERE o.status<>'Dibatalkan' AND p.stock>0 AND $w GROUP BY p.id ORDER BY c DESC LIMIT $n");
    $s->execute($pid ? [$pid] : [$uid, $uid]); $out = $s->fetchAll();
    foreach ($out as $r) $skip[] = (int)$r['id'];
  }
  if (count($out) < $n) {
    $s = $pdo->query('SELECT p.* FROM products p LEFT JOIN order_items i ON i.product_id=p.id WHERE p.stock>0 AND p.id NOT IN (' . implode(',', $skip)
      . ') GROUP BY p.id ORDER BY COALESCE(SUM(i.qty),0) DESC,p.id LIMIT ' . ($n - count($out)));
    $out = array_merge($out, $s->fetchAll());
  }
  return $out;
}
