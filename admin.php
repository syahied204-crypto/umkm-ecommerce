<?php require 'config.php'; need('Admin'); $msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  chk(); $a = $_POST['act'] ?? ''; $id = (int)($_POST['id'] ?? 0);
  $f = [trim($_POST['name'] ?? ''), trim($_POST['category'] ?? ''), max(0, (int)($_POST['price'] ?? 0)), max(0, (int)($_POST['stock'] ?? 0)), trim($_POST['emoji'] ?? '') ?: '📦', trim($_POST['description'] ?? '')];
  try {
    if ($a === 'add' && $f[0] !== '') $pdo->prepare('INSERT INTO products(name,category,price,stock,emoji,description) VALUES(?,?,?,?,?,?)')->execute($f);
    if ($a === 'save') $pdo->prepare('UPDATE products SET name=?,category=?,price=?,stock=?,emoji=?,description=? WHERE id=?')->execute([...$f, $id]);
    if ($a === 'del') $pdo->prepare('DELETE FROM products WHERE id=?')->execute([$id]);
  } catch (PDOException $x) { $msg = 'Produk sudah ada di pesanan dan tidak bisa dihapus. Set stok ke 0 saja.'; }
}
$ps = $pdo->query('SELECT * FROM products ORDER BY id')->fetchAll();
function fields($p = []) { $v = fn($k) => e($p[$k] ?? '');
  $i = fn($l, $n, $x = '') => '<label>' . $l . '<input name="' . $n . '" ' . $x . ' value="' . $v($n) . '"></label>';
  return $i('Nama', 'name', 'required') . $i('Kategori', 'category', 'required') . $i('Harga (Rp)', 'price', 'type="number" min="0" required')
   . $i('Stok', 'stock', 'type="number" min="0" required') . $i('Emoji', 'emoji', 'maxlength="8"') . $i('Deskripsi', 'description'); }
include 'header.php'; ?>
<h1>Kelola produk &amp; stok</h1><?php if ($msg) echo '<p class="err">' . e($msg) . '</p>'; ?>
<h2>Tambah produk</h2><form method="post" class="row"><input type="hidden" name="t" value="<?= csrf() ?>"><?= fields() ?><button name="act" value="add">Tambah</button></form>
<h2>Daftar produk (<?= count($ps) ?>)</h2>
<?php foreach ($ps as $p): ?><form method="post" class="row"><input type="hidden" name="t" value="<?= csrf() ?>"><input type="hidden" name="id" value="<?= $p['id'] ?>"><?= fields($p) ?>
<button name="act" value="save">Simpan</button><button name="act" value="del" class="del" onclick="return confirm('Hapus produk ini?')">Hapus</button></form><?php endforeach;
echo '<p><a href="orders.php">Kelola pesanan &rarr;</a></p>'; include 'footer.php';
