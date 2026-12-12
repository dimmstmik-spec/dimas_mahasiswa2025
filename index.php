<?php
/**
 * index.php — Halaman utama manajemen data mahasiswa (BAB 7: Delete & Confirmation Alerts).
 */

require_once __DIR__ . '/config/koneksi.php';

$view = ($_GET['view'] ?? 'aktif') === 'arsip' ? 'arsip' : 'aktif';
$statusTarget = $view === 'arsip' ? 0 : 1;

// Ambil jumlah data aktif & arsip untuk ringkasan tab
$counts = ['aktif' => 0, 'arsip' => 0];
$countQuery = mysqli_query(
    $conn,
    'SELECT status_aktif, COUNT(*) AS total FROM mahasiswa GROUP BY status_aktif'
);
if ($countQuery) {
    while ($row = mysqli_fetch_assoc($countQuery)) {
        if ((int) $row['status_aktif'] === 1) {
            $counts['aktif'] = (int) $row['total'];
        } else {
            $counts['arsip'] = (int) $row['total'];
        }
    }
    mysqli_free_result($countQuery);
}

// Ambil daftar mahasiswa sesuai tab (aktif / arsip)
$mahasiswaList = [];
$stmt = mysqli_prepare(
    $conn,
    'SELECT id_mhs, nim, nama, prodi, angkatan, status_aktif, deleted_at FROM mahasiswa WHERE status_aktif = ? ORDER BY id_mhs ASC'
);
if ($stmt) {
    mysqli_stmt_bind_param($stmt, 'i', $statusTarget);
    if (mysqli_stmt_execute($stmt)) {
        $result = mysqli_stmt_get_result($stmt);
        while ($row = mysqli_fetch_assoc($result)) {
            $mahasiswaList[] = $row;
        }
    }
    mysqli_stmt_close($stmt);
}

mysqli_close($conn);

// Pemetaan notifikasi status berdasarkan parameter ?pesan=...
$alerts = [
    'hapus_berhasil' => [
        'type' => 'success',
        'title' => 'Hard Delete Berhasil',
        'message' => 'Data mahasiswa telah dihapus secara permanen dari basis data.',
    ],
    'soft_delete_berhasil' => [
        'type' => 'warning',
        'title' => 'Soft Delete Berhasil',
        'message' => 'Data dipindahkan ke Arsip (status_aktif = 0) dan dapat dipulihkan kapan saja.',
    ],
    'pulihkan_berhasil' => [
        'type' => 'success',
        'title' => 'Data Dipulihkan',
        'message' => 'Data mahasiswa berhasil dikembalikan ke daftar aktif (status_aktif = 1).',
    ],
    'tambah_berhasil' => [
        'type' => 'success',
        'title' => 'Data Ditambahkan',
        'message' => 'Record mahasiswa baru berhasil disimpan ke basis data.',
    ],
    'id_tidak_valid' => [
        'type' => 'danger',
        'title' => 'Validasi Ditolak',
        'message' => 'Parameter ID tidak valid (harus berupa bilangan bulat positif). Tidak ada data yang dihapus.',
    ],
    'data_tidak_ditemukan' => [
        'type' => 'info',
        'title' => 'Data Tidak Ditemukan',
        'message' => 'Record dengan ID tersebut tidak ditemukan atau sudah terhapus sebelumnya.',
    ],
    'hapus_gagal' => [
        'type' => 'danger',
        'title' => 'Operasi Gagal',
        'message' => 'Terjadi kesalahan saat memproses penghapusan data di basis data.',
    ],
    'pulihkan_gagal' => [
        'type' => 'danger',
        'title' => 'Pemulihan Gagal',
        'message' => 'Terjadi kesalahan saat memulihkan data mahasiswa.',
    ],
];

$pesanKey = $_GET['pesan'] ?? '';
$activeAlert = $alerts[$pesanKey] ?? null;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dimas Mahasiswa 2025 - BAB 7 Delete &amp; Confirmation</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="container">
    <header class="page-header">
        <div>
            <span class="badge">STMIK Pamitran &bull; BAB 7: CRUD Delete</span>
            <h1>Sistem Manajemen Data Mahasiswa 2025</h1>
            <p class="subtitle">
                Implementasi <strong>Hard Delete</strong>, <strong>Soft Delete</strong>, validasi ID sisi server,
                serta <strong>Confirmation Alert</strong> sisi klien.
            </p>
        </div>
        <div class="header-actions">
            <a href="tambah.php" class="btn btn-primary">+ Tambah Mahasiswa</a>
        </div>
    </header>

    <?php if ($activeAlert !== null): ?>
        <div class="alert alert-<?= htmlspecialchars($activeAlert['type'], ENT_QUOTES, 'UTF-8') ?>" role="alert">
            <div>
                <strong><?= htmlspecialchars($activeAlert['title'], ENT_QUOTES, 'UTF-8') ?>:</strong>
                <?= htmlspecialchars($activeAlert['message'], ENT_QUOTES, 'UTF-8') ?>
            </div>
            <a href="index.php<?= $view === 'arsip' ? '?view=arsip' : '' ?>" class="alert-close" aria-label="Tutup notifikasi">&times;</a>
        </div>
    <?php endif; ?>

    <section class="toolbar">
        <nav class="tabs" aria-label="Filter status data">
            <a href="index.php" class="tab <?= $view === 'aktif' ? 'is-active' : '' ?>">
                Mahasiswa Aktif <span class="count-pill"><?= $counts['aktif'] ?></span>
            </a>
            <a href="index.php?view=arsip" class="tab <?= $view === 'arsip' ? 'is-active' : '' ?>">
                Arsip / Soft Delete <span class="count-pill"><?= $counts['arsip'] ?></span>
            </a>
        </nav>

        <label class="mode-toggle" title="Beralih antara Modal Konfirmasi modern dan confirm() bawaan browser">
            <input type="checkbox" id="useNativeConfirm">
            <span>Gunakan <code>confirm()</code> bawaan browser</span>
        </label>
    </section>

    <section class="card">
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>ID</th>
                        <th>NIM</th>
                        <th>Nama Mahasiswa</th>
                        <th>Program Studi</th>
                        <th><?= $view === 'arsip' ? 'Diarsipkan Pada' : 'Angkatan' ?></th>
                        <th class="col-actions">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (count($mahasiswaList) === 0): ?>
                    <tr>
                        <td colspan="7" class="empty-state">
                            <?php if ($view === 'arsip'): ?>
                                Tidak ada data mahasiswa di dalam arsip (Soft Delete).
                            <?php else: ?>
                                Belum ada data mahasiswa aktif. Silakan klik <strong>+ Tambah Mahasiswa</strong>.
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($mahasiswaList as $index => $mhs): ?>
                        <?php
                        $idMhs = (int) $mhs['id_mhs'];
                        $namaEsc = htmlspecialchars($mhs['nama'], ENT_QUOTES, 'UTF-8');
                        $nimEsc = htmlspecialchars($mhs['nim'], ENT_QUOTES, 'UTF-8');
                        ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><code>#<?= $idMhs ?></code></td>
                            <td><?= $nimEsc ?></td>
                            <td><strong><?= $namaEsc ?></strong></td>
                            <td><?= htmlspecialchars($mhs['prodi'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td>
                                <?php if ($view === 'arsip'): ?>
                                    <span class="muted"><?= htmlspecialchars((string) ($mhs['deleted_at'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></span>
                                <?php else: ?>
                                    <?= (int) $mhs['angkatan'] ?>
                                <?php endif; ?>
                            </td>
                            <td class="actions-cell">
                                <?php if ($view === 'aktif'): ?>
                                    <a
                                        href="hapus.php?id=<?= $idMhs ?>&amp;mode=soft"
                                        class="btn btn-warning btn-sm js-delete-trigger"
                                        data-mode="soft"
                                        data-nama="<?= $namaEsc ?>"
                                        data-nim="<?= $nimEsc ?>"
                                        onclick="return confirmDelete(this);"
                                    >
                                        Arsipkan (Soft)
                                    </a>
                                    <a
                                        href="hapus.php?id=<?= $idMhs ?>&amp;mode=hard"
                                        class="btn btn-danger btn-sm js-delete-trigger"
                                        data-mode="hard"
                                        data-nama="<?= $namaEsc ?>"
                                        data-nim="<?= $nimEsc ?>"
                                        onclick="return confirmDelete(this);"
                                    >
                                        Hapus (Hard)
                                    </a>
                                <?php else: ?>
                                    <a
                                        href="pulihkan.php?id=<?= $idMhs ?>"
                                        class="btn btn-success btn-sm"
                                    >
                                        Pulihkan
                                    </a>
                                    <a
                                        href="hapus.php?id=<?= $idMhs ?>&amp;mode=hard&amp;view=arsip"
                                        class="btn btn-danger btn-sm js-delete-trigger"
                                        data-mode="hard"
                                        data-nama="<?= $namaEsc ?>"
                                        data-nim="<?= $nimEsc ?>"
                                        onclick="return confirmDelete(this);"
                                    >
                                        Hapus Permanen
                                    </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <section class="card test-panel">
        <h2>Panel Pengujian Skenario BAB 7</h2>
        <p class="subtitle">
            Gunakan tautan di bawah ini untuk memverifikasi ketahanan validasi sisi server pada <code>hapus.php</code>:
        </p>
        <div class="test-links">
            <a href="hapus.php?id=abc" class="btn btn-secondary btn-sm">
                Uji Manipulasi URL (<code>hapus.php?id=abc</code>)
            </a>
            <a href="hapus.php?id=9999" class="btn btn-secondary btn-sm">
                Uji Data Kosong (<code>hapus.php?id=9999</code>)
            </a>
        </div>
    </section>
</div>

<!-- Modal Konfirmasi Penghapusan (Latihan Mandiri UI) -->
<div id="confirmModal" class="modal-backdrop" hidden aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
    <div class="modal-box">
        <div class="modal-icon" id="modalIcon">!</div>
        <h3 id="modalTitle">Konfirmasi Penghapusan</h3>
        <p id="modalDescription" class="modal-desc"></p>
        <div class="modal-actions">
            <button type="button" id="modalCancelBtn" class="btn btn-secondary">Batal</button>
            <a href="#" id="modalConfirmBtn" class="btn btn-danger">Ya, Lanjutkan</a>
        </div>
    </div>
</div>

<script src="assets/app.js"></script>
</body>
</html>
