<?php
/**
 * pulihkan.php — Mengembalikan data mahasiswa dari status Soft Delete (status_aktif = 0 -> 1).
 */

require_once __DIR__ . '/config/koneksi.php';

function redirectArchive(string $pesan): void
{
    header('Location: index.php?' . http_build_query([
        'view' => 'arsip',
        'pesan' => $pesan,
    ]));
    exit();
}

$idRaw = $_GET['id'] ?? '';
$idValid = filter_var($idRaw, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

if ($idValid === false || !is_numeric($idRaw)) {
    redirectArchive('id_tidak_valid');
}

$id = (int) $idValid;

$stmt = mysqli_prepare(
    $conn,
    'UPDATE mahasiswa SET status_aktif = 1, deleted_at = NULL WHERE id_mhs = ? AND status_aktif = 0'
);

if (!$stmt) {
    mysqli_close($conn);
    redirectArchive('pulihkan_gagal');
}

mysqli_stmt_bind_param($stmt, 'i', $id);
$executed = mysqli_stmt_execute($stmt);
$affectedRows = mysqli_stmt_affected_rows($stmt);

mysqli_stmt_close($stmt);
mysqli_close($conn);

if (!$executed) {
    redirectArchive('pulihkan_gagal');
}

if ($affectedRows === 0) {
    redirectArchive('data_tidak_ditemukan');
}

redirectArchive('pulihkan_berhasil');
