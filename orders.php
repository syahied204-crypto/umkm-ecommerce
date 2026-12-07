<?php require 'config.php'; need(); $adm = user()['role'] === 'Admin';
if ($adm && $_SERVER['REQUEST_METHOD'] === 'POST') {
  chk(); $id = (int)$_POST['id']; $st = $_POST['st'] ?? '';
  $s = $pdo->prepare('SELECT status FROM orders WHERE id=?'); $s->execute([$id]); $old = $s->fetchColumn();
  if (in_array($st, STATUS) && $old && $old !== 'Dibatalkan') {
    if ($st === 'Dibatalkan') $pdo->prepare('UPDATE products p JOIN order_items i ON i.product_id=p.id SET p.stock=p.stock+i.qty WHERE i.order_id=?')->execute([$id]);
    $pdo->prepare('UPDATE orders SET status=? WHERE id=?')->execute([$st, $id]);
  }
  header('Location: orders.php'); exit;
}
$s = $pdo->prepare("SELECT o.*,u.name,(SELECT GROUP_CONCAT(CONCAT(p.name,' ×',i.qty) SEPARATOR ', ') FROM order_items i JOIN products p ON p.id=i.product_id WHERE i.order_id=o.id) items
  FROM orders o JOIN users u ON u.id=o.user_id " . ($adm ? '' : 'WHERE o.user_id=? ') . 'ORDER BY o.id DESC');
$s->execute($adm ? [] : [user()['id']]); $os = $s->fetchAll();
include 'header.php'; ?>
<h1><?= $adm ? 'Semua pesanan' : 'Pesanan saya' ?></h1>
<?php if (isset($_GET['ok'])) echo '<p class="ok">Pesanan #' . (int)$_GET['ok'] . ' berhasil dibuat. Pembayaran disimulasikan.</p>'; ?>
<div class="scroll"><table><tr><th>#</th><?php if ($adm) echo '<th>Pelanggan</th>'; ?><th>Barang</th><th>Total</th><th>Metode</th><th>Status</th><th>Waktu</th></tr>
<?php foreach ($os as $r): ?><tr><td><?= $r['id'] ?></td><?php if ($adm) echo '<td>' . e($r['name']) . '</td>'; ?><td><?= e($r['items']) ?></td><td><?= rp($r['total']) ?></td><td><?= e($r['method']) ?></td>
<td><?php if ($adm && $r['status'] !== 'Dibatalkan'): ?><form method="post"><input type="hidden" name="t" value="<?= csrf() ?>"><input type="hidden" name="id" value="<?= $r['id'] ?>">
<select name="st"><?php foreach (STATUS as $x) echo '<option' . ($x === $r['status'] ? ' selected' : '') . '>' . $x . '</option>'; ?></select><button>Simpan</button></form>
<?php else: ?><span class="badge"><?= e($r['status']) ?></span><?php endif; ?></td><td><?= $r['created_at'] ?></td></tr><?php endforeach; ?></table></div>
<?php if (!$os) echo '<p>Belum ada pesanan.</p>'; include 'footer.php';
