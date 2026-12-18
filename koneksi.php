<?php

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $koneksi_database = mysqli_connect("localhost", "root", "", "sppku");
    mysqli_set_charset($koneksi_database, 'utf8mb4');
} catch (mysqli_sql_exception $exception) {
    error_log('Koneksi database gagal: ' . $exception->getMessage());

    if (PHP_SAPI === 'cli') {
        fwrite(STDERR, "Koneksi database gagal.\n");
        exit(1);
    }

    http_response_code(500);
    exit('Koneksi database gagal.');
}