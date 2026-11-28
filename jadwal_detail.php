<?php
// ============================================================
// ujian_kompetensi/jadwal_detail.php
// TUGAS SISWA (wajib) — halaman ini masih kosong.
//
// Lengkapi halaman ini untuk MENAMPILKAN DETAIL SATU JADWAL.
// Alur yang benar:
//   1. Ambil id_jadwal dari $_GET['id'].
//   2. SELECT satu baris jadwal + JOIN tabel kapal (prepared statement)
//      supaya bisa menampilkan nama_kapal.
//   3. Tampilkan seluruh kolom jadwal dalam tabel detail.
//   4. Tambahkan tombol "Kembali" ke jadwal.php.
//
// Contoh pola: lihat contoh.php (bagian DETAIL).
// ============================================================



require 'config/database.php';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$id_jadwal = $_GET['id'] ?? '';

if (empty($id_jadwal)) {
    die("ID jadwal tidak ditemukan.");
}

$stmt = $koneksi->prepare(
    "SELECT jadwal.*, kapal.nama_kapal
     FROM jadwal
     JOIN kapal ON jadwal.id_kapal = kapal.id_kapal
     WHERE jadwal.id_jadwal = ?"
);

$stmt->bind_param("i", $id_jadwal);
$stmt->execute();

$result = $stmt->get_result();
$data = $result->fetch_assoc();

if (!$data) {
    die("Data jadwal tidak ditemukan.");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Jadwal Kapal</title>

    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="container py-4">
    <h2 class="mb-3">Detail Jadwal Kapal</h2>

    <div class="card">
        <div class="card-header">
            Informasi Jadwal
        </div>

        <div class="card-body">
            <table class="table table-bordered">
                <tr>
                    <th width="30%">ID Jadwal</th>
                    <td><?= htmlspecialchars($data['id_jadwal']) ?></td>
                </tr>

                <tr>
                    <th>Nama Kapal</th>
                    <td><?= htmlspecialchars($data['nama_kapal']) ?></td>
                </tr>

                <tr>
                    <th>Asal</th>
                    <td><?= htmlspecialchars($data['asal']) ?></td>
                </tr>

                <tr>
                    <th>Tujuan</th>
                    <td><?= htmlspecialchars($data['tujuan']) ?></td>
                </tr>

                <tr>
                    <th>Tanggal</th>
                    <td><?= htmlspecialchars($data['tanggal']) ?></td>
                </tr>

                <tr>
                    <th>Jam Berangkat</th>
                    <td><?= htmlspecialchars($data['jam_berangkat']) ?></td>
                </tr>

                <tr>
                    <th>Jam Tiba</th>
                    <td><?= htmlspecialchars($data['jam_tiba']) ?></td>
                </tr>

                <tr>
                    <th>Harga</th>
                    <td>Rp <?= number_format($data['harga'], 0, ',', '.') ?></td>
                </tr>

                <tr>
                    <th>Status</th>
                    <td><?= htmlspecialchars($data['status']) ?></td>
                </tr>
            </table>

            <a href="jadwal.php" class="btn btn-secondary">
                Kembali
            </a>
        </div>
    </div>
</div>

<script src="assets/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>