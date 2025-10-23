<?php
session_start();
include 'db.php';

if (isset($_POST['tambah']) && $_SESSION['role'] == 1) {
    // 1. Validasi kelengkapan data
    $required_fields = ['nama_pembuat', 'nik', 'tgl_lahir', 'alamat', 'dokumen', 'status_persyaratan', 'status_proses', 'no_wa'];
    foreach ($required_fields as $field) {
        if (empty($_POST[$field])) {
            $_SESSION['alert'] = [
                'icon' => 'error',
                'title' => 'Data Tidak Lengkap',
                'text' => 'Harap isi semua field sebelum menyimpan.'
            ];
            header("Location: tambah.php");
            exit;
        }
    }

    // 2. Cek apakah NIK sudah ada (kecuali jika force_add aktif)
    $nik = $_POST['nik'];
    $cekStmt = $conn->prepare("SELECT nama_pembuat, dokumen FROM berkas WHERE nik = ?");
    $cekStmt->bind_param("s", $nik);
    $cekStmt->execute();
    $cekResult = $cekStmt->get_result();

    if ($cekResult->num_rows > 0 && !isset($_POST['force_add'])) {
        $existing = $cekResult->fetch_assoc();
        $_SESSION['duplicate_nik'] = [
            'nama' => $existing['nama_pembuat'],
            'dokumen' => $existing['dokumen'],
            'form_data' => $_POST
        ];
        header("Location: tambah.php");
        exit;
    }

    // 3. Simpan data
    $stmt = $conn->prepare("INSERT INTO berkas 
        (nama_pembuat, nik, tgl_lahir, alamat, dokumen, status_persyaratan, status_proses, no_wa, created_at) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())");
    $stmt->bind_param("ssssssss", 
        $_POST['nama_pembuat'], $_POST['nik'], $_POST['tgl_lahir'], $_POST['alamat'], 
        $_POST['dokumen'], $_POST['status_persyaratan'], $_POST['status_proses'], $_POST['no_wa']
    );

    if ($stmt->execute()) {
        $_SESSION['alert'] = [
            'icon' => 'success',
            'title' => 'Berhasil!',
            'text' => 'Data berhasil ditambahkan.'
        ];
    } else {
        $_SESSION['alert'] = [
            'icon' => 'error',
            'title' => 'Gagal Menyimpan',
            'text' => 'Terjadi kesalahan saat menyimpan data.'
        ];
    }

    header("Location: tambah.php");
    exit;
}
