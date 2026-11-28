<?php
require 'config/database.php';

// Hitung kapal aktif
$query_kapal = $koneksi->query(
    "SELECT COUNT(*) AS total FROM kapal WHERE status = 'Aktif'"
);
$kapal_aktif = $query_kapal->fetch_assoc()['total'];

// Hitung jadwal bulan ini
$query_jadwal = $koneksi->query(
    "SELECT COUNT(*) AS total
     FROM jadwal
     WHERE MONTH(tanggal) = MONTH(CURDATE())
     AND YEAR(tanggal) = YEAR(CURDATE())"
);
$jadwal_bulan_ini = $query_jadwal->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Penjadwalan Kapal</title>

    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="container py-4">
    <h2 class="mb-4">Dashboard Penjadwalan Kapal</h2>

    <div class="row g-3">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Kapal Aktif</h5>
                    <h2 class="text-primary">
                        <?= $kapal_aktif ?>
                    </h2>
                    <a href="kapal.php" class="btn btn-primary btn-sm">
                        Lihat Data Kapal
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Jadwal Bulan Ini</h5>
                    <h2 class="text-success">
                        <?= $jadwal_bulan_ini ?>
                    </h2>
                    <a href="jadwal.php" class="btn btn-success btn-sm">
                        Lihat Jadwal
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-4">
        <a href="kapal.php" class="btn btn-outline-primary">
            Data Kapal
        </a>

        <a href="jadwal.php" class="btn btn-outline-success">
            Data Jadwal
        </a>

        <a href="laporan_jadwal.php" class="btn btn-outline-dark">
            Laporan Jadwal
        </a>
    </div>
</div>

<script src="assets/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>