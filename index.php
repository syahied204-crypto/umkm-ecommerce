<?php require 'config.php';
$q = trim($_GET['q'] ?? ''); $c = $_GET['cat'] ?? ''; $o = $_GET['o'] ?? '';
$w = ['1']; $a = [];
if ($q !== '') { $w[] = '(name LIKE ? OR description LIKE ?)'; $a[] = "%$q%"; $a[] = "%$q%"; }
if ($c !== '') { $w[] = 'category=?'; $a[] = $c; }
$order = ['murah' => 'price ASC', 'mahal' => 'price DESC'][$o] ?? 'id DESC';
$s = $pdo->prepare('SELECT * FROM products WHERE ' . implode(' AND ', $w) . " ORDER BY $order"); $s->execute($a); $ps = $s->fetchAll();
$cats = $pdo->query('SELECT DISTINCT category FROM products ORDER BY 1')->fetchAll(PDO::FETCH_COLUMN);
$filtering = $q !== '' || $c !== '';
include 'header.php'; ?>
<form class="filter" method="get">
  <input name="q" placeholder="Cari produk..." value="<?= e($q) ?>">
  <select name="cat"><option value="">Semua kategori</option><?php foreach ($cats as $k): ?><option <?= $k === $c ? 'selected' : '' ?>><?= e($k) ?></option><?php endforeach; ?></select>
  <select name="o"><option value="">Terbaru</option><option value="murah" <?= $o === 'murah' ? 'selected' : '' ?>>Termurah</option><option value="mahal" <?= $o === 'mahal' ? 'selected' : '' ?>>Termahal</option></select>
  <button>Cari</button>
</form>
<?php if (!$filtering): ?><h2><?= user() && $pdo->query('SELECT 1 FROM orders WHERE user_id=' . (int)user()['id'] . ' LIMIT 1')->fetch() ? 'Rekomendasi untuk Anda' : 'Produk terlaris' ?></h2>
<div class="grid"><?php foreach (rec(user()['id'] ?? 0) as $p) echo card($p); ?></div><?php endif; ?>
<h2>Semua produk (<?= count($ps) ?>)</h2>
<div class="grid"><?php foreach ($ps as $p) echo card($p); ?></div>
<?php if (!$ps) echo '<p>Produk tidak ditemukan.</p>'; include 'footer.php';
