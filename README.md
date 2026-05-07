<?php
require_once '../config/database.php';
$pageTitle  = 'Profil Pengguna';
$activePage = 'profile';
$rootPath   = '../';
$db = getDB();

$msg = ''; $msgType = '';
$userId = $_SESSION['user_id'];

// Fetch user
$user = $db->query("SELECT * FROM users WHERE id = $userId")->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama    = sanitize($_POST['nama'] ?? '');
    $email   = sanitize($_POST['email'] ?? '');
    $jabatan = sanitize($_POST['jabatan'] ?? '');
    $pw      = $_POST['password'] ?? '';
    $pw2     = $_POST['password2'] ?? '';

    if (empty($nama)) {
        $msg = 'Nama tidak boleh kosong!'; $msgType = 'danger';
    } elseif (!empty($pw) && $pw !== $pw2) {
        $msg = 'Konfirmasi password tidak cocok!'; $msgType = 'danger';
    } else {
        if (!empty($pw)) {
            $hash = password_hash($pw, PASSWORD_DEFAULT);
            $stmt = $db->prepare("UPDATE users SET nama=?, email=?, jabatan=?, password=? WHERE id=?");
            $stmt->bind_param("ssssi", $nama, $email, $jabatan, $hash, $userId);
        } else {
            $stmt = $db->prepare("UPDATE users SET nama=?, email=?, jabatan=? WHERE id=?");
            $stmt->bind_param("sssi", $nama, $email, $jabatan, $userId);
        }
        $stmt->execute(); $stmt->close();
        $_SESSION['user_nama']    = $nama;
        $_SESSION['user_jabatan'] = $jabatan;
        $user = $db->query("SELECT * FROM users WHERE id = $userId")->fetch_assoc();
        $msg = 'Profil berhasil disimpan!'; $msgType = 'success';
    }
}

require_once '../includes/header.php';
?>

<div class="breadcrumb">Beranda <span>/ Profil Pengguna</span></div>

<?php if ($msg): ?>
  <div class="alert alert-<?= $msgType ?>">
    <?= $msgType === 'success' ? '✅' : '⚠️' ?> <?= htmlspecialchars($msg) ?>
  </div>
<?php endif; ?>

<div class="card profile-card">
  <div class="profile-avatar-section">
    <div class="profile-avatar-large">
      <?= strtoupper(substr($user['nama'], 0, 1)) ?>
    </div>
    <div class="profile-info">
      <h3><?= htmlspecialchars($user['nama']) ?></h3>
      <p><?= htmlspecialchars($user['jabatan']) ?> — Kantor Camat Simangumban</p>
    </div>
  </div>

  <form method="POST" action="profile.php">
    <div class="form-grid">
      <div class="form-group">
        <label>Nama Lengkap <span class="required">*</span></label>
        <input type="text" name="nama" required value="<?= htmlspecialchars($user['nama']) ?>">
      </div>
      <div class="form-group">
        <label>Username (tidak dapat diubah)</label>
        <input type="text" value="<?= htmlspecialchars($user['username']) ?>" disabled style="opacity:0.6">
      </div>
      <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" value="<?= htmlspecialchars($user['email'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label>Jabatan</label>
        <input type="text" name="jabatan" value="<?= htmlspecialchars($user['jabatan'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label>Password Baru <small style="color:var(--text-muted)">(kosongkan jika tidak diubah)</small></label>
        <input type="password" name="password" placeholder="Password baru" autocomplete="new-password">
      </div>
      <div class="form-group">
        <label>Konfirmasi Password Baru</label>
        <input type="password" name="password2" placeholder="Ulangi password baru" autocomplete="new-password">
      </div>
    </div>
    <div class="form-footer">
      <button type="submit" class="btn btn-primary">💾 Simpan Perubahan</button>
    </div>
  </form>
</div>

<?php require_once '../includes/footer.php'; ?>
