<?php require_once 'config.php'; $n = array_sum(cart()); ?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Pasar UMKM</title><link rel="stylesheet" href="style.css"></head><body>
<header><a href="index.php" class="logo">🛍️ Pasar UMKM</a><nav>
<a href="index.php">Katalog</a><a href="cart.php">Keranjang (<?= $n ?>)</a>
<?php if (user()): ?><a href="orders.php">Pesanan</a><?php if (user()['role'] === 'Admin'): ?><a href="admin.php">Kelola</a><?php endif; ?>
<a href="logout.php">Keluar (<?= e(user()['name']) ?>)</a><?php else: ?><a href="login.php">Masuk</a><?php endif; ?>
</nav></header><main>
