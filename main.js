-- ============================================================
-- DATABASE: Sistem Informasi Pengarsipan Surat Masuk & Keluar
-- Kantor Camat Simangumban
-- ============================================================

CREATE DATABASE IF NOT EXISTS `arsip_surat` 
  DEFAULT CHARACTER SET utf8mb4 
  COLLATE utf8mb4_unicode_ci;

USE `arsip_surat`;

-- ------------------------------------------------------------
-- Tabel: users (pengguna sistem)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `users` (
  `id`         INT(11) NOT NULL AUTO_INCREMENT,
  `nama`       VARCHAR(100) NOT NULL,
  `username`   VARCHAR(50) NOT NULL UNIQUE,
  `password`   VARCHAR(255) NOT NULL,
  `email`      VARCHAR(100) DEFAULT NULL,
  `jabatan`    VARCHAR(100) DEFAULT 'Staff Administrasi',
  `foto`       VARCHAR(255) DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- Tabel: surat_masuk
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `surat_masuk` (
  `id`          INT(11) NOT NULL AUTO_INCREMENT,
  `no_surat`    VARCHAR(100) NOT NULL,
  `perihal`     VARCHAR(255) NOT NULL,
  `pengirim`    VARCHAR(150) NOT NULL,
  `tujuan`      VARCHAR(150) NOT NULL,
  `tanggal`     DATE NOT NULL,
  `keterangan`  TEXT DEFAULT NULL,
  `file_surat`  VARCHAR(255) DEFAULT NULL,
  `created_by`  INT(11) DEFAULT NULL,
  `created_at`  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_sm_user` (`created_by`),
  CONSTRAINT `fk_sm_user` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- Tabel: surat_keluar
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `surat_keluar` (
  `id`          INT(11) NOT NULL AUTO_INCREMENT,
  `no_surat`    VARCHAR(100) NOT NULL,
  `perihal`     VARCHAR(255) NOT NULL,
  `pengirim`    VARCHAR(150) NOT NULL,
  `tujuan`      VARCHAR(150) NOT NULL,
  `tanggal`     DATE NOT NULL,
  `keterangan`  TEXT DEFAULT NULL,
  `file_surat`  VARCHAR(255) DEFAULT NULL,
  `created_by`  INT(11) DEFAULT NULL,
  `created_at`  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_sk_user` (`created_by`),
  CONSTRAINT `fk_sk_user` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- Data awal: users
-- ------------------------------------------------------------
INSERT INTO `users` (`nama`, `username`, `password`, `email`, `jabatan`) VALUES
('Administrator', 'admin', '$2y$10$DgPcu/3V4zRZXSS7DKAeseKzmbIcDDqydMG2g9MOBR4bpDKLW86.O', 'admin@simangumban.go.id', 'Staff Administrasi'),
('Kepala Tata Usaha', 'ktu', '$2y$10$DgPcu/3V4zRZXSS7DKAeseKzmbIcDDqydMG2g9MOBR4bpDKLW86.O', 'ktu@simangumban.go.id', 'Kepala Tata Usaha');

-- ------------------------------------------------------------
-- Data awal: surat_masuk
-- ------------------------------------------------------------
INSERT INTO `surat_masuk` (`no_surat`, `perihal`, `pengirim`, `tujuan`, `tanggal`, `keterangan`, `created_by`) VALUES
('001/SM/2025', 'Undangan Rapat Koordinasi Kecamatan', 'Bupati Tapanuli Utara', 'Camat Simangumban', '2025-04-10', 'Rapat dilaksanakan di Aula Kabupaten pada 15 April 2025', 1),
('002/SM/2025', 'Laporan Kegiatan Pembangunan Desa', 'Kepala Desa Simangumban Julu', 'Camat Simangumban', '2025-04-18', 'Laporan triwulan pertama tahun 2025', 1),
('003/SM/2025', 'Permohonan Pencairan Dana BLT', 'Kepala Desa Simangumban Jae', 'Camat Simangumban', '2025-05-02', 'Perlu ditindaklanjuti segera', 1),
('004/SM/2025', 'Surat Keterangan Domisili Usaha', 'PT Maju Bersama', 'Camat Simangumban', '2025-05-05', '', 1),
('005/SM/2025', 'Permohonan Izin Keramaian', 'Panitia HUT RI Desa Aek Nauli', 'Camat Simangumban', '2025-05-06', 'Kegiatan tanggal 17 Agustus 2025', 1);

-- ------------------------------------------------------------
-- Data awal: surat_keluar
-- ------------------------------------------------------------
INSERT INTO `surat_keluar` (`no_surat`, `perihal`, `pengirim`, `tujuan`, `tanggal`, `keterangan`, `created_by`) VALUES
('001/SK/2025', 'Surat Rekomendasi Izin Usaha', 'Camat Simangumban', 'Dinas Perindustrian Tapanuli Utara', '2025-04-12', 'Rekomendasi untuk CV Sejahtera Mandiri', 1),
('002/SK/2025', 'Pemberitahuan Jadwal Posyandu Bulanan', 'Camat Simangumban', 'Seluruh Kepala Desa se-Kec. Simangumban', '2025-04-22', 'Posyandu dijadwalkan 3 Mei 2025', 1),
('003/SK/2025', 'Undangan Musyawarah Perencanaan Pembangunan', 'Camat Simangumban', 'Kepala Desa dan Tokoh Masyarakat', '2025-04-28', 'Musrenbang Kecamatan Tahun 2025', 1),
('004/SK/2025', 'Laporan Realisasi Anggaran Triwulan I', 'Camat Simangumban', 'Bupati Tapanuli Utara', '2025-05-01', 'Laporan keuangan periode Januari-Maret 2025', 1);
