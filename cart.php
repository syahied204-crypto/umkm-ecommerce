<?php require 'config.php'; $msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  chk(); $a = $_POST['act'] ?? ''; $id = (int)($_POST['id'] ?? 0);
  if ($a === 'add') {
    $s = $pdo->prepare('SELECT stock FROM products WHERE id=?'); $s->execute([$id]);
    $q = min((int)$s->fetchColumn(), ($_SESSION['cart'][$id] ?? 0) + max(1, (int)($_POST['qty'] ?? 1)));
    if ($q > 0) $_SESSION['cart'][$id] = $q; header('Location: cart.php'); exit;
  }
  if ($a === 'upd') { $q = (int)($_POST['qty'] ?? 0); if ($q > 0) $_SESSION['cart'][$id] = $q; else unset($_SESSION['cart'][$id]); header('Location: cart.php'); exit; }
  if ($a === 'out') {
    need(); $cart = cart(); $m = in_array($_POST['m'] ?? '', ['Transfer Bank', 'E-Wallet', 'COD']) ? $_POST['m'] : 'COD';
    try {
      if (!$cart) throw new Exception('Keranjang kosong');
      $pdo->beginTransaction(); $tot = 0; $rows = [];
      foreach ($cart as $pid => $q) {
        $s = $pdo->prepare('SELECT * FROM products WHERE id=? FOR UPDATE'); $s->execute([$pid]); $p = $s->fetch();
        if (!$p || $p['stock'] < $q) throw new Exception('Stok "' . ($p['name'] ?? '?') . '" tidak mencukupi');
        $rows[] = [$p, $q]; $tot += $p['price'] * $q;
      }
      // Simulasi pembayaran: Transfer/E-Wallet langsung dianggap berhasil (Dibayar), COD menunggu (Baru)
      $pdo->prepare('INSERT INTO orders(user_id,total,status,method) VALUES(?,?,?,?)')->execute([user()['id'], $tot, $m === 'COD' ? 'Baru' : 'Dibayar', $m]);
      $oid = $pdo->lastInsertId();
      foreach ($rows as [$p, $q]) {
        $pdo->prepare('INSERT INTO order_items(order_id,product_id,qty,price) VALUES(?,?,?,?)')->execute([$oid, $p['id'], $q, $p['price']]);
        $pdo->prepare('UPDATE products SET stock=stock-? WHERE id=?')->execute([$q, $p['id']]);
      }
      $pdo->commit(); $_SESSION['cart'] = []; header('Location: orders.php?ok=' . $oid); exit;
    } catch (Exception $x) { if ($pdo->inTransaction()) $pdo->rollBack(); $msg = $x->getMessage(); }
  }
}
$items = []; $tot = 0;
if (cart()) foreach ($pdo->query('SELECT * FROM products WHERE id IN (' . implode(',', array_map('intval', array_keys(cart()))) . ')') as $p) $items[] = $p;
include 'header.php'; ?>
<h1>Keranjang</h1><?php if ($msg) echo '<p class="err">' . e($msg) . '</p>'; ?>
<?php if (!$items): ?><p>Keranjang kosong. <a href="index.php">Belanja dulu</a></p><?php else: ?>
<?php foreach ($items as $p): $q = cart()[$p['id']]; $tot += $p['price'] * $q; ?>
<form method="post" class="line"><input type="hidden" name="t" value="<?= csrf() ?>"><input type="hidden" name="act" value="upd"><input type="hidden" name="id" value="<?= $p['id'] ?>">
  <span><?= e($p['emoji'] . ' ' . $p['name']) ?></span><span><?= rp($p['price']) ?></span>
  <input type="number" name="qty" value="<?= $q ?>" min="0" max="<?= (int)$p['stock'] ?>"><button>Ubah</button><b><?= rp($p['price'] * $q) ?></b></form>
<?php endforeach; ?>
<p class="total">Total: <?= rp($tot) ?></p>
<?php if (user()): ?><form method="post" class="line"><input type="hidden" name="t" value="<?= csrf() ?>"><input type="hidden" name="act" value="out">
  <select name="m"><option>Transfer Bank</option><option>E-Wallet</option><option>COD</option></select><button>Checkout &amp; bayar (simulasi)</button></form>
<?php else: ?><p><a href="login.php">Masuk</a> untuk checkout.</p><?php endif; endif; include 'footer.php';
