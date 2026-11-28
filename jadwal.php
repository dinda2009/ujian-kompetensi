<?php
// ============================================================
// ujian_kompetensi/jadwal.php
// TUGAS SISWA (wajib) — halaman ini masih kosong.
//
// Lengkapi halaman ini untuk MENAMPILKAN DAFTAR JADWAL.
// Alur yang benar:
//   1. require config/database.php.
//   2. SELECT dari tabel jadwal + JOIN tabel kapal
//      (tampilkan nama_kapal, bukan id_kapal).
//   3. Kolom yang wajib tampil: nama kapal, tanggal, asal, tujuan,
//      jam_berangkat, jam_tiba, harga, status.
//   4. Tambahkan tombol "Tambah" (ke jadwal_tambah.php) dan
//      link "Detail" (ke jadwal_detail.php?id=...).
//
// Contoh pola: lihat contoh.php (bagian daftar dengan JOIN).
// ============================================================


require 'config/database.php';

$query = "SELECT jadwal.*, kapal.nama_kapal
          FROM jadwal
          JOIN kapal ON jadwal.id_kapal = kapal.id_kapal";

$result = $koneksi->query($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Jadwal Kapal</title>
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="container py-4">

    <h2 class="mb-3">Daftar Jadwal Kapal</h2>

    <a href="jadwal_tambah.php" class="btn btn-primary mb-3">
        + Tambah Jadwal
    </a>

    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>Nama Kapal</th>
                    <th>Tanggal</th>
                    <th>Asal</th>
                    <th>Tujuan</th>
                    <th>Jam Berangkat</th>
                    <th>Jam Tiba</th>
                    <th>Harga</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php while ($row = $result->fetch_assoc()) { ?>
                <tr>
                    <td><?= htmlspecialchars($row['nama_kapal']) ?></td>
                    <td><?= htmlspecialchars($row['tanggal']) ?></td>
                    <td><?= htmlspecialchars($row['asal']) ?></td>
                    <td><?= htmlspecialchars($row['tujuan']) ?></td>
                    <td><?= htmlspecialchars($row['jam_berangkat']) ?></td>
                    <td><?= htmlspecialchars($row['jam_tiba']) ?></td>
                    <td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
                    <td><?= htmlspecialchars($row['status']) ?></td>
                    <td>
                        <a href="jadwal_detail.php?id=<?= $row['id_jadwal'] ?>"
                           class="btn btn-sm btn-info">
                            Detail
                        </a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

</div>

<script src="assets/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>