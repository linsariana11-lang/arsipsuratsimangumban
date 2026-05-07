<?php
// includes/header.php
requireLogin();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $pageTitle ?? 'Sistem Pengarsipan Surat' ?> — Kantor Camat Simangumban</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= $rootPath ?? '' ?>css/style.css">
</head>
<body>
<div class="wrapper">

<!-- SIDEBAR -->
<aside class="sidebar">
  <div class="sidebar-logo">
    <div class="emblem">🏛️</div>
    <h1>Sistem Informasi Pengarsipan Surat Masuk dan Surat Keluar</h1>
    <p>Kantor Camat Simangumban</p>
  </div>
  <div class="sidebar-user">
    <div class="user-avatar"><?= strtoupper(substr($_SESSION['user_nama'] ?? 'A', 0, 1)) ?></div>
    <div class="user-info">
      <div class="name"><?= htmlspecialchars($_SESSION['user_nama'] ?? 'Administrator') ?></div>
      <div class="role"><?= htmlspecialchars($_SESSION['user_jabatan'] ?? 'Staff') ?></div>
    </div>
  </div>
  <nav class="sidebar-nav">
    <div class="nav-label">Menu Utama</div>
    <a class="nav-item <?= ($activePage === 'home') ? 'active' : '' ?>" href="<?= $rootPath ?? '' ?>index.php">
      <span class="icon">🏠</span> <span>Beranda</span>
    </a>
    <div class="nav-label">Pengarsipan</div>
    <a class="nav-item <?= ($activePage === 'masuk') ? 'active' : '' ?>" href="<?= $rootPath ?? '' ?>pages/surat_masuk.php">
      <span class="icon">📥</span> <span>Surat Masuk</span>
    </a>
    <a class="nav-item <?= ($activePage === 'keluar') ? 'active' : '' ?>" href="<?= $rootPath ?? '' ?>pages/surat_keluar.php">
      <span class="icon">📤</span> <span>Surat Keluar</span>
    </a>
    <div class="nav-label">Akun</div>
    <a class="nav-item <?= ($activePage === 'profile') ? 'active' : '' ?>" href="<?= $rootPath ?? '' ?>pages/profile.php">
      <span class="icon">👤</span> <span>Profil Pengguna</span>
    </a>
  </nav>
  <div class="sidebar-bottom">
    <a href="<?= $rootPath ?? '' ?>logout.php" class="logout-btn">
      <span>🚪</span> <span>Keluar</span>
    </a>
  </div>
</aside>

<!-- MAIN -->
<main class="main">
  <div class="topbar">
    <div class="topbar-title"><?= $pageTitle ?? 'Beranda' ?></div>
    <div class="topbar-date">
      <?php
        setlocale(LC_TIME, 'id_ID.UTF-8', 'id_ID', 'id');
        $days = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
        $months = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
        echo $days[date('w')] . ', ' . date('d') . ' ' . $months[date('n')-1] . ' ' . date('Y');
      ?>
    </div>
  </div>
  <div class="content">
