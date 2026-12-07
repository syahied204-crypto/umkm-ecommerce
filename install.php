<?php // Jalankan sekali, lalu HAPUS file ini.
$pdo = new PDO('mysql:host=localhost;charset=utf8mb4', 'root', '', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
$pdo->exec('CREATE DATABASE IF NOT EXISTS umkm CHARACTER SET utf8mb4'); $pdo->exec('USE umkm');
$pdo->exec("CREATE TABLE IF NOT EXISTS users(id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(100),email VARCHAR(100) UNIQUE,password VARCHAR(255),role ENUM('Admin','Pelanggan') DEFAULT 'Pelanggan')");
$pdo->exec("CREATE TABLE IF NOT EXISTS products(id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(120),category VARCHAR(60),price INT,stock INT DEFAULT 0,emoji VARCHAR(8) DEFAULT '📦',description TEXT)");
$pdo->exec("CREATE TABLE IF NOT EXISTS orders(id INT AUTO_INCREMENT PRIMARY KEY,user_id INT,total INT,status ENUM('Baru','Dibayar','Dikirim','Selesai','Dibatalkan') DEFAULT 'Baru',method VARCHAR(30),created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,FOREIGN KEY(user_id) REFERENCES users(id))");
$pdo->exec("CREATE TABLE IF NOT EXISTS order_items(id INT AUTO_INCREMENT PRIMARY KEY,order_id INT,product_id INT,qty INT,price INT,FOREIGN KEY(order_id) REFERENCES orders(id),FOREIGN KEY(product_id) REFERENCES products(id))");
if (!$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn()) {
  foreach ([['Administrator','admin@umkm.test','Admin'],['Budi Pelanggan','budi@umkm.test','Pelanggan'],['Siti Pelanggan','siti@umkm.test','Pelanggan']] as $u)
    $pdo->prepare('INSERT INTO users(name,email,password,role) VALUES(?,?,?,?)')->execute([$u[0], $u[1], password_hash('password123', PASSWORD_DEFAULT), $u[2]]);
  $price = [];
  foreach ([['Keripik Tempe Renyah','Makanan',15000,50,'🍘','Keripik tempe khas Malang, gurih dan renyah.'],
    ['Kopi Robusta Bubuk','Minuman',45000,30,'☕','Kopi robusta lokal, sangrai medium, 250 gram.'],
    ['Madu Hutan Asli','Minuman',85000,20,'🍯','Madu murni dari hutan, 500 ml.'],
    ['Sambal Bawang Pedas','Makanan',22000,40,'🌶️','Sambal bawang botol, tahan 3 bulan.'],
    ['Sapu Tangan Batik Tulis','Fashion',65000,15,'🧣','Batik tulis asli, motif parang.'],
    ['Tas Anyaman Pandan','Kerajinan',120000,10,'👜','Tas anyaman tangan pengrajin lokal.'],
    ['Dodol Garut','Makanan',18000,60,'🍬','Dodol manis tradisional, isi 10.'],
    ['Teh Melati Seduh','Minuman',30000,35,'🍵','Teh melati wangi, 100 gram.'],
    ['Gelang Rotan','Kerajinan',25000,25,'📿','Gelang rotan unisex handmade.']] as $i => $p) {
    $pdo->prepare('INSERT INTO products(name,category,price,stock,emoji,description) VALUES(?,?,?,?,?,?)')->execute([$p[0], $p[1], $p[2], $p[3], $p[4], $p[5]]);
    $price[$i + 1] = $p[2];
  }
  // Histori pembelian contoh agar rekomendasi langsung terlihat
  foreach ([[3,[1,2]],[3,[1,2,4]],[3,[3,8]],[3,[7,8]],[2,[1]]] as [$uid, $items]) {
    $pdo->prepare("INSERT INTO orders(user_id,total,status,method) VALUES(?,?,'Selesai','Transfer Bank')")->execute([$uid, array_sum(array_map(fn($i) => $price[$i], $items))]);
    $oid = $pdo->lastInsertId();
    foreach ($items as $i) $pdo->prepare('INSERT INTO order_items(order_id,product_id,qty,price) VALUES(?,?,1,?)')->execute([$oid, $i, $price[$i]]);
  }
}
echo 'Instalasi selesai. Login admin: admin@umkm.test / password123. Hapus install.php sekarang.';
