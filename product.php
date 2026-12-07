<?php require 'config.php';
$s = $pdo->prepare('SELECT * FROM products WHERE id=?'); $s->execute([(int)($_GET['id'] ?? 0)]); $p = $s->fetch();
if (!$p) { http_response_code(404); exit('Produk tidak ditemukan'); }
include 'header.php'; ?>
<div class="detail"><div class="img big"><?= e($p['emoji']) ?></div><div>
  <h1><?= e($p['name']) ?></h1><small><?= e($p['category']) ?></small>
  <p class="price"><?= rp($p['price']) ?></p><p><?= e($p['description']) ?></p>
  <p>Stok: <?= (int)$p['stock'] ?></p>
  <?php if ($p['stock'] > 0): ?><form method="post" action="cart.php">
    <input type="hidden" name="t" value="<?= csrf() ?>"><input type="hidden" name="act" value="add"><input type="hidden" name="id" value="<?= $p['id'] ?>">
    <input type="number" name="qty" value="1" min="1" max="<?= (int)$p['stock'] ?>"><button>Tambah ke keranjang</button></form>
  <?php else: ?><p><b>Stok habis</b></p><?php endif; ?>
</div></div>
<h2>Pelanggan yang membeli ini juga membeli</h2>
<div class="grid"><?php foreach (rec(0, $p['id']) as $r) echo card($r); ?></div>
<?php include 'footer.php';
