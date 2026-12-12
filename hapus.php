<?php
/**
 * hapus.php — Logika penghapusan data mahasiswa (Hard Delete & Soft Delete).
 *
 * Alur logika (BAB 7):
 * 1. Koneksi ke database
 * 2. Menangkap ID & mode dari URL ($_GET)
 * 3. Validasi tipe data ID (integer positif)
 * 4. Eksekusi query aman dengan Prepared Statement (anti SQL Injection)
 * 5. Verifikasi affected_rows & redireksi dengan pesan status
 */

require_once __DIR__ . '/config/koneksi.php';

/**
 * Mengarahkan pengguna kembali ke index.php dengan parameter pesan dan view opsional.
 */
function redirectWithStatus(string $pesan, string $view = 'aktif'): void
{
    $params = ['pesan' => $pesan];
    if ($view === 'arsip') {
        $params['view'] = 'arsip';
    }
    header('Location: index.php?' . http_build_query($params));
    exit();
}

// 2. Menangkap parameter dari URL
$idRaw = $_GET['id'] ?? '';
$mode = ($_GET['mode'] ?? 'hard') === 'soft' ? 'soft' : 'hard';
$returnView = ($_GET['view'] ?? 'aktif') === 'arsip' ? 'arsip' : 'aktif';

// 3. Validasi ketat: pastikan ID adalah bilangan bulat positif
$idValid = filter_var($idRaw, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if ($idValid === false || !is_numeric($idRaw)) {
    redirectWithStatus('id_tidak_valid', $returnView);
}

$id = (int) $idValid;

// 4. Eksekusi query penghapusan menggunakan Prepared Statement
if ($mode === 'soft') {
    $sql = 'UPDATE mahasiswa SET status_aktif = 0, deleted_at = NOW() WHERE id_mhs = ? AND status_aktif = 1';
    $successMessage = 'soft_delete_berhasil';
} else {
    $sql = 'DELETE FROM mahasiswa WHERE id_mhs = ?';
    $successMessage = 'hapus_berhasil';
}

$stmt = mysqli_prepare($conn, $sql);
if (!$stmt) {
    mysqli_close($conn);
    redirectWithStatus('hapus_gagal', $returnView);
}

mysqli_stmt_bind_param($stmt, 'i', $id);
$executed = mysqli_stmt_execute($stmt);
$affectedRows = mysqli_stmt_affected_rows($stmt);

mysqli_stmt_close($stmt);
mysqli_close($conn);

// 5. Cek hasil eksekusi & jumlah baris yang terpengaruh
if (!$executed) {
    redirectWithStatus('hapus_gagal', $returnView);
}

if ($affectedRows === 0) {
    // Skenario data kosong (misal: hapus.php?id=9999)
    redirectWithStatus('data_tidak_ditemukan', $returnView);
}

redirectWithStatus($successMessage, $returnView);
