<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Tambah Data Berkas</title>
<link rel="stylesheet" href="tambah.css" />
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
  <nav>
    <div class="nav-left">
      <div class="logo" aria-hidden="true"></div>
      <div class="site-title">Kecamatan Mauk</div>
    </div>

    <div class="nav-right">
      <a href="index.php" class="nav-link">Beranda</a>

      <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 1): ?>
        <div class="nav-dropdown">
          <button class="hamburger-toggle" aria-expanded="false" aria-label="Buka menu">&#9776;</button>

          <div id="dropdown-content" class="dropdown-content" role="menu" aria-hidden="true">
    <a href="tambah.php">➕ Tambah Data Baru</a>
    <a href="logout.php">🚪 Logout</a>
    <a href="profil.php">👤 Profil</a>
          </div>
        </div>

        <div class="dropdown-overlay" aria-hidden="true"></div>
      <?php else: ?>
        <a href="login.php" class="nav-link">Login</a>
      <?php endif; ?>
    </div>
  </nav>

  <main>
    <div class="card">
      <h2>📝 FORM TAMBAH DATA</h2>

      <form method="POST" action="proses_tambah.php">
        <div>
          <label for="nama_pembuat">Nama Pembuat</label>
          <input type="text" id="nama_pembuat" name="nama_pembuat" required />
        </div>

        <div>
          <label for="nik">NIK</label>
          <input type="text" id="nik" name="nik" maxlength="16" required pattern="[0-9]{16}" title="Masukkan 16 digit NIK (angka)" />
        </div>

        <div>
          <label for="tgl_lahir">Tanggal Lahir</label>
          <input type="date" id="tgl_lahir" name="tgl_lahir" required />
        </div>

        <div>
          <label for="alamat">Alamat</label>
          <input type="text" id="alamat" name="alamat" required />
        </div>

        <div>
          <label for="dokumen">Dokumen</label>
          <select id="dokumen" name="dokumen" required>
            <option value="" disabled selected>Pilih dokumen</option>
            <option value="KTP">KTP</option>
            <option value="E-KTP">E-KTP</option>
            <option value="KK">KK</option>
            <option value="KIA">KIA</option>
            <option value="Akta kelahiran">Akta kelahiran</option>
            <option value="Akta kematian">Akta kematian</option>
            <option value="Surat pindah datang">Surat pindah datang</option>
            <option value="Surat pindah keluar">Surat pindah keluar</option>
          </select>
        </div>

        <div>
          <label for="status_persyaratan">Status Persyaratan</label>
          <select id="status_persyaratan" name="status_persyaratan" required>
            <option value="" disabled selected>Pilih status persyaratan</option>
            <option value="Sudah Lengkap">Sudah Lengkap</option>
            <option value="Belum Lengkap">Belum Lengkap</option>
          </select>
        </div>

        <div>
          <label for="status_proses">Status Proses</label>
          <select id="status_proses" name="status_proses" required>
            <option value="" disabled selected>Pilih status proses</option>
            <option value="Sedang Diproses">Sedang Diproses</option>
            <option value="Sudah Diproses">Sudah Diproses</option>
          </select>
        </div>

        <div>
          <label for="no_wa">No WA</label>
          <input type="text" id="no_wa" name="no_wa" required pattern="62[0-9]+" title="Masukkan nomor WA yang diawali 62 (tanpa + atau 0)" />
        </div>

        <div class="button-group">
          <button type="submit" name="tambah">Simpan</button>
        </div>
      </form>
    </div>
  </main>

  <?php
  // SweetAlert dari session (jika ada)
  if (isset($_SESSION['alert'])) {
    $alert = json_encode($_SESSION['alert'], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
    echo "<script>const alertData = $alert; Swal.fire({icon: alertData.icon, title: alertData.title, text: alertData.text, confirmButtonText:'OK'});</script>";
    unset($_SESSION['alert']);
  }

  // Konfirmasi apabila NIK duplicate
  if (isset($_SESSION['duplicate_nik'])) {
    $data = $_SESSION['duplicate_nik'];
    $form = isset($data['form_data']) ? $data['form_data'] : [];
    $nama = isset($data['nama']) ? $data['nama'] : '';
    $dokumen = isset($data['dokumen']) ? $data['dokumen'] : '';

    $form_json   = json_encode($form, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
    $nama_js     = json_encode($nama, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
    $dokumen_js  = json_encode($dokumen, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);

    echo "<script>
      Swal.fire({
        icon: 'warning',
        title: 'NIK Sudah Terdaftar',
        html: '<b>Nama:</b> ' + $nama_js + '<br><b>Dokumen:</b> ' + $dokumen_js + '<br><br>Ingin tetap menambahkan data baru?',
        showCancelButton: true,
        confirmButtonText: 'Ya, tambahkan',
        cancelButtonText: 'Tidak',
        reverseButtons: true
      }).then((result) => {
        if (result.isConfirmed) {
          const formData = $form_json;
          const form = document.createElement('form');
          form.method = 'POST';
          form.action = 'proses_tambah.php';

          for (const key in formData) {
            if (Object.prototype.hasOwnProperty.call(formData, key)) {
              const input = document.createElement('input');
              input.type = 'hidden';
              input.name = key;
              input.value = formData[key];
              form.appendChild(input);
            }
          }

          const force = document.createElement('input');
          force.type = 'hidden';
          force.name = 'force_add';
          force.value = '1';
          form.appendChild(force);

          document.body.appendChild(form);
          form.submit();
        }
      });
    </script>";

    unset($_SESSION['duplicate_nik']);
  }
  ?>

  <script>
    document.addEventListener('DOMContentLoaded', function(){
      const form = document.querySelector('form');
      const noWaInput = document.getElementById('no_wa');

      if (form && noWaInput) {
        form.addEventListener('submit', function(e){
          const noWa = noWaInput.value.trim();
          if (!/^62[0-9]+$/.test(noWa)) {
            e.preventDefault();
            Swal.fire({icon: 'error', title: 'Nomor WA Tidak Valid', text: 'Nomor WA harus diawali dengan angka 62 (tanpa + atau 0).', confirmButtonText: 'OK'});
          }
        });
      }

      // Dropdown behaviour (safe guard jika elemen tidak ada)
      const hamburger = document.querySelector('.hamburger-toggle');
      const dropdown = document.querySelector('.nav-dropdown');
      const overlay = document.querySelector('.dropdown-overlay');

      if (hamburger && dropdown && overlay) {
        hamburger.addEventListener('click', function(){
          const isOpen = dropdown.classList.toggle('active');
          overlay.classList.toggle('active', isOpen);
          hamburger.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
          // aria-hidden pada panel
          const panel = document.getElementById('dropdown-content');
          if (panel) panel.setAttribute('aria-hidden', isOpen ? 'false' : 'true');
        });

        overlay.addEventListener('click', function(){
          dropdown.classList.remove('active');
          overlay.classList.remove('active');
          hamburger.setAttribute('aria-expanded','false');
          const panel = document.getElementById('dropdown-content');
          if (panel) panel.setAttribute('aria-hidden','true');
        });

        // tutup dengan ESC
        document.addEventListener('keydown', function(e){
          if (e.key === 'Escape') {
            dropdown.classList.remove('active');
            overlay.classList.remove('active');
            hamburger.setAttribute('aria-expanded','false');
            const panel = document.getElementById('dropdown-content');
            if (panel) panel.setAttribute('aria-hidden','true');
          }
        });
      }
    });
  </script>
</body>
</html>