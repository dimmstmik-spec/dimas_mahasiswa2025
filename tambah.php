<?php
/**
 * tambah.php — Menambahkan data mahasiswa baru untuk keperluan uji coba CRUD & Delete.
 */

require_once __DIR__ . '/config/koneksi.php';

$error = '';
$formData = [
    'nim' => '',
    'nama' => '',
    'prodi' => 'Teknik Informatika',
    'angkatan' => date('Y'),
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formData['nim'] = trim((string) ($_POST['nim'] ?? ''));
    $formData['nama'] = trim((string) ($_POST['nama'] ?? ''));
    $formData['prodi'] = trim((string) ($_POST['prodi'] ?? ''));
    $formData['angkatan'] = trim((string) ($_POST['angkatan'] ?? ''));

    $angkatanInt = filter_var(
        $formData['angkatan'],
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 2000, 'max_range' => 2099]]
    );

    if ($formData['nim'] === '' || $formData['nama'] === '' || $formData['prodi'] === '' || $angkatanInt === false) {
        $error = 'Semua kolom wajib diisi dengan format yang valid (angkatan antara 2000–2099).';
    } else {
        $stmt = mysqli_prepare(
            $conn,
            'INSERT INTO mahasiswa (nim, nama, prodi, angkatan, status_aktif) VALUES (?, ?, ?, ?, 1)'
        );

        if (!$stmt) {
            $error = 'Gagal menyiapkan query penyimpanan data.';
        } else {
            mysqli_stmt_bind_param($stmt, 'sssi', $formData['nim'], $formData['nama'], $formData['prodi'], $angkatanInt);
            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_close($stmt);
                mysqli_close($conn);
                header('Location: index.php?pesan=tambah_berhasil');
                exit();
            }

            if (mysqli_errno($conn) === 1062) {
                $error = 'NIM sudah terdaftar. Gunakan NIM yang berbeda.';
            } else {
                $error = 'Gagal menyimpan data mahasiswa.';
            }
            mysqli_stmt_close($stmt);
        }
    }
}

mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Mahasiswa - Dimas Mahasiswa 2025</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="container">
    <header class="page-header">
        <div>
            <span class="badge">STMIK Pamitran &bull; BAB 7</span>
            <h1>Tambah Data Mahasiswa</h1>
            <p class="subtitle">Tambahkan record baru untuk menguji fitur Soft Delete dan Hard Delete.</p>
        </div>
        <a href="index.php" class="btn btn-secondary">&larr; Kembali ke Daftar</a>
    </header>

    <?php if ($error !== ''): ?>
        <div class="alert alert-danger" role="alert">
            <strong>Perhatian:</strong> <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <section class="card form-card">
        <form method="POST" action="tambah.php" class="form-grid">
            <div class="form-group">
                <label for="nim">NIM</label>
                <input
                    type="text"
                    id="nim"
                    name="nim"
                    required
                    maxlength="20"
                    placeholder="Contoh: 202501007"
                    value="<?= htmlspecialchars($formData['nim'], ENT_QUOTES, 'UTF-8') ?>"
                >
            </div>

            <div class="form-group">
                <label for="nama">Nama Lengkap</label>
                <input
                    type="text"
                    id="nama"
                    name="nama"
                    required
                    maxlength="100"
                    placeholder="Contoh: Andi Wijaya"
                    value="<?= htmlspecialchars($formData['nama'], ENT_QUOTES, 'UTF-8') ?>"
                >
            </div>

            <div class="form-group">
                <label for="prodi">Program Studi</label>
                <select id="prodi" name="prodi" required>
                    <?php
                    $prodiOptions = ['Teknik Informatika', 'Sistem Informasi', 'Manajemen Informatika', 'Komputerisasi Akuntansi'];
                    foreach ($prodiOptions as $option):
                        $selected = $formData['prodi'] === $option ? 'selected' : '';
                    ?>
                        <option value="<?= htmlspecialchars($option, ENT_QUOTES, 'UTF-8') ?>" <?= $selected ?>>
                            <?= htmlspecialchars($option, ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="angkatan">Angkatan</label>
                <input
                    type="number"
                    id="angkatan"
                    name="angkatan"
                    required
                    min="2000"
                    max="2099"
                    value="<?= htmlspecialchars((string) $formData['angkatan'], ENT_QUOTES, 'UTF-8') ?>"
                >
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Simpan Mahasiswa</button>
                <a href="index.php" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </section>
</div>
</body>
</html>
