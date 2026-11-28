<?php
// ============================================================
// ujian_kompetensi/kapal_hapus.php
// TUGAS SISWA (nilai bonus) — halaman ini masih kosong.
//
// Lengkapi halaman ini untuk MENGHAPUS data kapal.
// Alur yang benar:
//   1. Ambil id_kapal dari $_GET['id'] untuk menampilkan konfirmasi.
//   2. Tampilkan pesan: "Yakin hapus kapal ini?" + form konfirmasi (POST).
//   3. Saat form di-submit (POST), CEK DULU apakah kapal sudah dipakai:
//        SELECT COUNT(*) FROM jadwal WHERE id_kapal = ?
//   4. Kalau COUNT > 0, TOLAK (tampilkan: kapal sudah dipakai di jadwal).
//   5. Kalau COUNT = 0, baru jalankan DELETE (prepared statement),
//      lalu arahkan kembali ke kapal.php?status=simpan.
//
// Ingat: aksi hapus memakai POST, bukan link GET.
// Contoh pola: lihat kasirsmk/supplier_hapus.php.
// ============================================================
 


require __DIR__ . '/config/database.php';

$id = (int) ($_GET['id'] ?? $_POST['id_kapal'] ?? 0);

if ($id <= 0) {
    header('Location: kapal.php');
    exit;
}

// 1. Ambil data kapal berdasarkan ID
$stmt = mysqli_prepare(
    $koneksi,
    'SELECT id_kapal, kode_kapal, nama_kapal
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

// 2. Proses hapus saat form konfirmasi dikirim
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // 3. Cek apakah kapal sudah digunakan di jadwal
    $stmt = mysqli_prepare(
        $koneksi,
        'SELECT COUNT(*) AS total
         FROM jadwal
         WHERE id_kapal = ?'
    );

    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $data = mysqli_fetch_assoc($result);

    mysqli_stmt_close($stmt);

    $totalJadwal = (int) $data['total'];

    // 4. Tolak jika kapal sudah dipakai
    if ($totalJadwal > 0) {
        $error = 'Kapal sudah dipakai di jadwal dan tidak bisa dihapus.';
    } else {

        // 5. Hapus kapal jika belum digunakan
        $stmt = mysqli_prepare(
            $koneksi,
            'DELETE FROM kapal WHERE id_kapal = ?'
        );

        mysqli_stmt_bind_param($stmt, 'i', $id);

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);

            header('Location: kapal.php?status=simpan');
            exit;
        } else {
            $error = 'Gagal menghapus data kapal.';
        }

        mysqli_stmt_close($stmt);
    }
}

$judul = 'Hapus Kapal';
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
        <h1 class="h4 mb-0">Hapus Data Kapal</h1>
    </div>

    <div class="card-body">

        <?php if ($error !== ''): ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <div class="alert alert-warning">
            Yakin hapus kapal ini?
            <br>
            <strong>
                <?= htmlspecialchars($kapal['kode_kapal']) ?> -
                <?= htmlspecialchars($kapal['nama_kapal']) ?>
            </strong>
        </div>

        <form method="post">
            <input type="hidden"
                   name="id_kapal"
                   value="<?= (int) $kapal['id_kapal'] ?>">

            <button type="submit" class="btn btn-danger">
                Ya, Hapus
            </button>

            <a href="kapal.php" class="btn btn-secondary">
                Batal
            </a>
        </form>

    </div>
</div>

<?php require __DIR__ . '/partials/footer.php'; ?>