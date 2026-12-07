<?php require 'config.php'; $msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  chk();
  if (($_POST['act'] ?? '') === 'reg') {
    $n = trim($_POST['name'] ?? ''); $em = trim($_POST['email'] ?? ''); $pw = $_POST['password'] ?? '';
    if ($n === '' || !filter_var($em, FILTER_VALIDATE_EMAIL) || strlen($pw) < 6) $msg = 'Isi nama, email valid, dan sandi minimal 6 karakter.';
    else try { $pdo->prepare("INSERT INTO users(name,email,password,role) VALUES(?,?,?,'Pelanggan')")->execute([$n, $em, password_hash($pw, PASSWORD_DEFAULT)]); $msg = 'Registrasi berhasil, silakan masuk.'; }
    catch (PDOException $x) { $msg = 'Email sudah terdaftar.'; }
  } else {
    $s = $pdo->prepare('SELECT * FROM users WHERE email=?'); $s->execute([trim($_POST['email'] ?? '')]); $u = $s->fetch();
    if ($u && password_verify($_POST['password'] ?? '', $u['password'])) {
      session_regenerate_id(true); $_SESSION['u'] = ['id' => $u['id'], 'name' => $u['name'], 'role' => $u['role']];
      header('Location: ' . ($u['role'] === 'Admin' ? 'admin.php' : 'index.php')); exit;
    } $msg = 'Email atau sandi salah.';
  }
}
include 'header.php'; ?>
<?php if ($msg) echo '<p class="err">' . e($msg) . '</p>'; ?>
<div class="auth"><form method="post"><h2>Masuk</h2><input type="hidden" name="t" value="<?= csrf() ?>">
<input name="email" type="email" placeholder="Email" required><input name="password" type="password" placeholder="Sandi" required><button>Masuk</button></form>
<form method="post"><h2>Daftar</h2><input type="hidden" name="t" value="<?= csrf() ?>"><input type="hidden" name="act" value="reg">
<input name="name" placeholder="Nama" required><input name="email" type="email" placeholder="Email" required><input name="password" type="password" placeholder="Sandi (min. 6)" required><button>Daftar</button></form></div>
<?php include 'footer.php';
