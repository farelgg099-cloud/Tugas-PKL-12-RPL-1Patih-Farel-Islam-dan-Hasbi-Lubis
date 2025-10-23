CREATE DATABASE IF NOT EXISTS db;
USE db;

CREATE TABLE berkas (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama_pembuat VARCHAR(100),
  nik VARCHAR(16),
  tgl_lahir DATE,
  alamat TEXT,
  dokumen ENUM('KTP', 'E-KTP', 'KK', 'KIA', 'Akta kelahiran', 'Akta kematian', 'Surat pindah datang', 'Surat pindah keluar'),
  status_persyaratan ENUM('Sudah Lengkap', 'Belum Lengkap'),
  status_proses ENUM('Sedang Diproses', 'Sudah Diproses'),
  no_wa VARCHAR(20)
);
