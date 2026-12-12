<?php
/**
 * Konfigurasi koneksi database MySQL menggunakan MySQLi.
 */

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'db_kampus');

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    mysqli_set_charset($conn, 'utf8mb4');
} catch (mysqli_sql_exception $e) {
    http_response_code(500);
    die(
        'Koneksi database gagal: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') .
        '<br>Pastikan layanan <strong>MySQL</strong> di XAMPP sudah di-Start (port 3306) dan database <strong>db_kampus</strong> sudah di-import dari <code>sql/db_kampus.sql</code>.'
    );
}
