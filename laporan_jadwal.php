<?php
// ============================================================
// ujian_kompetensi/laporan_jadwal.php
// TUGAS SISWA (wajib) — halaman ini masih kosong.
//
// Lengkapi halaman ini untuk MEMBUAT LAPORAN JADWAL.
// Alur yang benar:
//   1. require config/database.php.
//   2. SELECT daftar kapal untuk dropdown filter.
//   3. SELECT jadwal + JOIN kapal; bila filter kapal dipilih,
//      tambahkan WHERE id_kapal = ? (prepared statement).
//   4. Tampilkan tabel laporan + total pendapatan (SUM harga).
//   5. Tambahkan tombol "Cetak" (window.print()).
//
// Contoh pola: lihat contoh_laporan.php (filter + JOIN + total + cetak).
// ============================================================



require 'config/database.php';

// 1. Ambil daftar kapal untuk dropdown filter
$kapal = $koneksi->query("SELECT * FROM kapal");

// Ambil pilihan filter kapal
$id_kapal = $_GET['id_kapal'] ?? '';

// 2. Query laporan jadwal dengan JOIN kapal
$sql = "SELECT jadwal.*, kapal.nama_kapal
        FROM jadwal
        JOIN kapal ON jadwal.id_kapal = kapal.id_kapal";

if (!empty($id_kapal)) {
    $sql .= " WHERE jadwal.id_kapal = ?";
}

$sql .= " ORDER BY jadwal.tanggal DESC";

$stmt = $koneksi->prepare($sql);

if (!empty($id_kapal)) {
    $stmt->bind_param("i", $id_kapal);
}

$stmt->execute();
$result = $stmt->get_result();

// 3. Hitung total pendapatan menggunakan SUM
$sql_total = "SELECT SUM(harga) AS total_pendapatan FROM jadwal";

if (!empty($id_kapal)) {
    $sql_total .= " WHERE id_kapal = ?";
}

$stmt_total = $koneksi->prepare($sql_total);

if (!empty($id_kapal)) {
    $stmt_total->bind_param("i", $id_kapal);
}

$stmt_total->execute();
$total = $stmt_total->get_result()->fetch_assoc();

$total_pendapatan = $total['total_pendapatan'] ?? 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Jadwal Kapal</title>

    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/style.css">

    <style>
        @media print {
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>
<body>

<div class="container py-4">
    <h2 class="mb-3">Laporan Jadwal Kapal</h2>

    <!-- Filter kapal -->
    <form method="GET" class="row g-2 mb-3 no-print">
        <div class="col-md-4">
            <select name="id_kapal" class="form-select">
                <option value="">-- Semua Kapal --</option>

                <?php while ($k = $kapal->fetch_assoc()) { ?>
                    <option value="<?= $k['id_kapal'] ?>"
                        <?= $id_kapal == $k['id_kapal'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($k['nama_kapal']) ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <div class="col-auto">
            <button type="submit" class="btn btn-primary">
                Filter
            </button>

            <a href="laporan_jadwal.php" class="btn btn-secondary">
                Reset
            </a>
        </div>
    </form>

    <!-- Total pendapatan -->
    <div class="card mb-3">
        <div class="card-body">
            <h5>Total Pendapatan</h5>
            <h3 class="text-success">
                Rp <?= number_format($total_pendapatan, 0, ',', '.') ?>
            </h3>
        </div>
    </div>

    <!-- Tabel laporan -->
    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Nama Kapal</th>
                    <th>Tanggal</th>
                    <th>Asal</th>
                    <th>Tujuan</th>
                    <th>Jam Berangkat</th>
                    <th>Jam Tiba</th>
                    <th>Harga</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                <?php if ($result->num_rows > 0) { ?>
                    <?php $no = 1; ?>

                    <?php while ($row = $result->fetch_assoc()) { ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($row['nama_kapal']) ?></td>
                            <td><?= htmlspecialchars($row['tanggal']) ?></td>
                            <td><?= htmlspecialchars($row['asal']) ?></td>
                            <td><?= htmlspecialchars($row['tujuan']) ?></td>
                            <td><?= htmlspecialchars($row['jam_berangkat']) ?></td>
                            <td><?= htmlspecialchars($row['jam_tiba']) ?></td>
                            <td>
                                Rp <?= number_format($row['harga'], 0, ',', '.') ?>
                            </td>
                            <td><?= htmlspecialchars($row['status']) ?></td>
                        </tr>
                    <?php } ?>

                <?php } else { ?>
                    <tr>
                        <td colspan="9" class="text-center">
                            Tidak ada data jadwal.
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <!-- Tombol cetak -->
    <div class="no-print mt-3">
        <button onclick="window.print()" class="btn btn-success">
            Cetak Laporan
        </button>

        <a href="index.php" class="btn btn-secondary">
            Kembali
        </a>
    </div>
</div>

<script src="assets/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>