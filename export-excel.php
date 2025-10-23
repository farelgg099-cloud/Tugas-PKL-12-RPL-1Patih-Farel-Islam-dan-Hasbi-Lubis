<?php
session_start();
include 'db.php';

// hanya admin yang bisa export
if ($_SESSION['role'] != 1) {
    die("Akses ditolak!");
}

// Ambil filter dari GET (sama seperti di tampilan tabel)
$where = [];
if (!empty($_GET['status_proses'])) {
    $status_proses = $conn->real_escape_string($_GET['status_proses']);
    $where[] = "status_proses = '$status_proses'";
}
if (!empty($_GET['nik'])) {
    $nik = $conn->real_escape_string($_GET['nik']);
    $where[] = "nik = '$nik'";
}

$whereSQL = "";
if (!empty($where)) {
    $whereSQL = "WHERE " . implode(" AND ", $where);
}

header("Content-Type: application/vnd.ms-excel; charset=utf-8");
header("Content-Disposition: attachment; filename=data_berkas.xls");
header("Pragma: no-cache");
header("Expires: 0");

echo "<table border='1' cellpadding='5' cellspacing='0'>";
echo "<thead>
        <tr style='background-color:#f2f2f2; font-weight:bold; text-align:center;'>
            <th>No</th>
            <th>Nama</th>
            <th>NIK</th>
            <th>Tanggal Lahir</th>
            <th>Alamat</th>
            <th>Dokumen</th>
            <th>Status Persyaratan</th>
            <th>Status Proses</th>
            <th>No WA</th>
        </tr>
      </thead>";
echo "<tbody>";

$no = 1;
$sql = "SELECT * FROM berkas $whereSQL ORDER BY id DESC";
$result = $conn->query($sql);

while ($row = $result->fetch_assoc()) {
    echo "<tr>
            <td>".$no++."</td>
            <td>".$row['nama_pembuat']."</td>
            <td>".$row['nik']."</td>
            <td>".$row['tgl_lahir']."</td>
            <td>".$row['alamat']."</td>
            <td>".$row['dokumen']."</td>
            <td>".$row['status_persyaratan']."</td>
            <td>".$row['status_proses']."</td>
            <td>".$row['no_wa']."</td>
          </tr>";
}
echo "</tbody>";
echo "</table>";

exit;
?>
