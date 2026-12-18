<?php

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once __DIR__ . '/../koneksi.php';
require_once __DIR__ . '/fungsi_tagihan.php';

if (!$koneksi_database) {
    fwrite(STDERR, "Koneksi database tidak tersedia.\n");
    exit(1);
}

$zonaWaktu = new DateTimeZone('Asia/Jakarta');
$tanggal = new DateTimeImmutable('today', $zonaWaktu);
$transaksiDimulai = false;

try {
    mysqli_begin_transaction($koneksi_database);
    $transaksiDimulai = true;
    $hasil = buatTagihanBulanan($koneksi_database, $tanggal);
    mysqli_commit($koneksi_database);
    $transaksiDimulai = false;

    printf(
        "Tagihan periode %02d/%d (%s), jatuh tempo %s: %d tagihan baru.\n",
        $hasil['bulan'],
        $hasil['tahun'],
        $hasil['tahun_ajaran'],
        $hasil['jatuh_tempo'],
        $hasil['tagihan_baru']
    );
} catch (mysqli_sql_exception | RuntimeException $exception) {
    if ($transaksiDimulai) {
        mysqli_rollback($koneksi_database);
    }
    error_log('Gagal membuat tagihan bulanan: ' . $exception->getMessage());
    fwrite(STDERR, $exception->getMessage() . "\n");
    exit(1);
}
