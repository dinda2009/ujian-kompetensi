<?php
// ============================================================
// ujian_kompetensi/jadwal_tambah.php
// TUGAS SISWA (wajib) — halaman ini masih kosong.
//
// Lengkapi halaman ini untuk MENAMBAH jadwal baru.
// Alur yang benar:
//   1. require config/database.php.
//   2. SELECT daftar kapal untuk mengisi dropdown (SELECT).
//   3. Tampilkan form: pilih kapal (dropdown), asal, tujuan, tanggal
//      (type=date), jam_berangkat, jam_tiba (type=time), harga, status.
//   4. Validasi: kapal wajib dipilih, tanggal & jam wajib diisi.
//   5. Saat submit (POST), jalankan INSERT (prepared statement),
//      lalu arahkan kembali ke jadwal.php?status=simpan.
//
// Contoh pola: lihat contoh.php (bagian form tambah + dropdown).
// ============================================================



require 'config/database.php';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $kapal = $koneksi->query("SELECT * FROM kapal");

    if (isset($_POST['simpan'])) {
        $id_kapal = $_POST['id_kapal'];
        $asal = $_POST['asal'];
        $tujuan = $_POST['tujuan'];
        $tanggal = $_POST['tanggal'];
        $jam_berangkat = $_POST['jam_berangkat'];
        $jam_tiba = $_POST['jam_tiba'];
        $harga = $_POST['harga'];
        $status = $_POST['status'];

        if (
            empty($id_kapal) ||
            empty($tanggal) ||
            empty($jam_berangkat) ||
            empty($jam_tiba)
        ) {
            $error = "Kapal, tanggal, dan jam wajib diisi!";
        } else {
            $stmt = $koneksi->prepare(
                "INSERT INTO jadwal
                (id_kapal, asal, tujuan, tanggal, jam_berangkat,
                jam_tiba, harga, status)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
            );

            $stmt->bind_param(
                "isssssis",
                $id_kapal,
                $asal,
                $tujuan,
                $tanggal,
                $jam_berangkat,
                $jam_tiba,
                $harga,
                $status
            );

            $stmt->execute();

            header("Location: jadwal.php?status=simpan");
            exit;
        }
    }
} catch (Throwable $e) {
    $error = "Database error: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Jadwal Kapal</title>
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="container py-4">
    <h2 class="mb-3">Tambah Jadwal Kapal</h2>

    <?php if (isset($error)) { ?>
        <div class="alert alert-danger">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php } ?>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Pilih Kapal</label>
            <select name="id_kapal" class="form-select" required>
                <option value="">-- Pilih Kapal --</option>
                <?php while ($k = $kapal->fetch_assoc()) { ?>
                    <option value="<?= $k['id_kapal'] ?>">
                        <?= htmlspecialchars($k['nama_kapal']) ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Asal</label>
            <input type="text" name="asal" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Tujuan</label>
            <input type="text" name="tujuan" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Tanggal</label>
            <input type="date" name="tanggal" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Jam Berangkat</label>
            <input type="time" name="jam_berangkat" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Jam Tiba</label>
            <input type="time" name="jam_tiba" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Harga</label>
            <input type="number" name="harga" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select" required>
                <option value="Terjadwal">Terjadwal</option>
                <option value="Berangkat">Berangkat</option>
                <option value="Selesai">Selesai</option>
                <option value="Batal">Batal</option>
            </select>
        </div>

        <button type="submit" name="simpan" class="btn btn-primary">
            Simpan
        </button>

        <a href="jadwal.php" class="btn btn-secondary">Kembali</a>
    </form>
</div>

<script src="assets/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>