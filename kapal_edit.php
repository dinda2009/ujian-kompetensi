<?php
// ============================================================
// ujian_kompetensi/kapal_edit.php
// TUGAS SISWA (nilai bonus) — halaman ini masih kosong.
//
// Lengkapi halaman ini untuk MENGUBAH data kapal.
// Alur yang benar:
//   1. Ambil id_kapal dari $_GET['id'].
//   2. SELECT data kapal berdasarkan id (prepared statement).
//   3. Tampilkan form yang SUDAH TERISI .
//   4. Saat form di-submit (POST), jalankan UPDATE (prepared statement),
//      lalu arahkan kembali ke kapal.php?status=simpan.
//
// Contoh pola: lihat kasirsmk/produk_edit.php dan contoh.php.
// ============================================================



require __DIR__ . '/config/database.php';

$id = (int) ($_GET['id'] ?? 0);

if ($id <= 0) {
    header('Location: kapal.php');
    exit;
}

// 1. Ambil data kapal berdasarkan ID
$stmt = mysqli_prepare(
    $koneksi,
    'SELECT id_kapal, kode_kapal, nama_kapal, jenis, kapasitas, status
     FROM kapal
     WHERE id_kapal = ?'
);

mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$kapal = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

if (!$kapal) {
    header('Location: kapal.php');
    exit;
}

$error = '';

// 2. Proses UPDATE saat form dikirim
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode = trim($_POST['kode_kapal'] ?? '');
    $nama = trim($_POST['nama_kapal'] ?? '');
    $jenis = trim($_POST['jenis'] ?? '');
    $kapasitas = (int) ($_POST['kapasitas'] ?? 0);
    $status = $_POST['status'] ?? '';

    if ($kode === '' || $nama === '' || $jenis === '') {
        $error = 'Semua kolom harus diisi.';
    } elseif ($kapasitas <= 0) {
        $error = 'Kapasitas harus lebih dari 0.';
    } elseif (!in_array($status, ['aktif', 'perbaikan', 'nonaktif'], true)) {
        $error = 'Status kapal tidak valid.';
    } else {
        $stmt = mysqli_prepare(
            $koneksi,
            'UPDATE kapal
             SET kode_kapal = ?, nama_kapal = ?, jenis = ?,
                 kapasitas = ?, status = ?
             WHERE id_kapal = ?'
        );

        mysqli_stmt_bind_param(
            $stmt,
            'sssisi',
            $kode,
            $nama,
            $jenis,
            $kapasitas,
            $status,
            $id
        );

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            header('Location: kapal.php?status=simpan');
            exit;
        } else {
            $error = 'Gagal mengubah data kapal. Cek kode kapal.';
        }

        mysqli_stmt_close($stmt);
    }

    // Agar input yang sudah diketik tidak hilang
    $kapal['kode_kapal'] = $kode;
    $kapal['nama_kapal'] = $nama;
    $kapal['jenis'] = $jenis;
    $kapal['kapasitas'] = $kapasitas;
    $kapal['status'] = $status;
}

$judul = 'Edit Kapal';
$halaman = 'kapal';

require __DIR__ . '/partials/header.php';
?>

<div class="mb-3">
    <a href="kapal.php" class="btn btn-outline-secondary">
        &larr; Kembali
    </a>
</div>

<div class="card">
    <div class="card-header">
        <h1 class="h4 mb-0">Edit Data Kapal</h1>
    </div>

    <div class="card-body">

        <?php if ($error !== ''): ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="post">

            <div class="mb-3">
                <label class="form-label">Kode Kapal</label>
                <input type="text"
                       name="kode_kapal"
                       class="form-control"
                       value="<?= htmlspecialchars($kapal['kode_kapal']) ?>"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Nama Kapal</label>
                <input type="text"
                       name="nama_kapal"
                       class="form-control"
                       value="<?= htmlspecialchars($kapal['nama_kapal']) ?>"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Jenis Kapal</label>
                <input type="text"
                       name="jenis"
                       class="form-control"
                       value="<?= htmlspecialchars($kapal['jenis']) ?>"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Kapasitas</label>
                <input type="number"
                       name="kapasitas"
                       class="form-control"
                       min="1"
                       value="<?= (int) $kapal['kapasitas'] ?>"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select" required>
                    <option value="aktif"
                        <?= $kapal['status'] === 'aktif' ? 'selected' : '' ?>>
                        Aktif
                    </option>

                    <option value="perbaikan"
                        <?= $kapal['status'] === 'perbaikan' ? 'selected' : '' ?>>
                        Perbaikan
                    </option>

                    <option value="nonaktif"
                        <?= $kapal['status'] === 'nonaktif' ? 'selected' : '' ?>>
                        Nonaktif
                    </option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">
                Simpan Perubahan
            </button>

            <a href="kapal.php" class="btn btn-secondary">
                Batal
            </a>

        </form>
    </div>
</div>

<?php require __DIR__ . '/partials/footer.php'; 