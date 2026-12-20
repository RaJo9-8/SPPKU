<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$level = (int) ($_SESSION['level'] ?? 0);
if (empty($_SESSION['id_user']) || !in_array($level, [2, 3], true)) {
    http_response_code(403);
    exit('Akses bukti pembayaran ditolak.');
}

require_once __DIR__ . '/../koneksi.php';

$idLaporanInput = $_GET['id'] ?? '';
$idLaporan = is_string($idLaporanInput)
    ? filter_var($idLaporanInput, FILTER_VALIDATE_INT)
    : false;
if (!$idLaporan || $idLaporan < 1) {
    http_response_code(400);
    exit('ID laporan tidak valid.');
}

try {
    if ($level === 2) {
        $hasil = mysqli_execute_query(
            $koneksi_database,
            'SELECT bukti_transfer FROM t_laporan_pembayaran WHERE id_laporan = ?',
            [$idLaporan]
        );
    } else {
        $hasil = mysqli_execute_query(
            $koneksi_database,
            "SELECT lp.bukti_transfer
             FROM t_laporan_pembayaran AS lp
             INNER JOIN t_orang_tua AS ot ON ot.id_orang_tua = lp.id_orang_tua
             WHERE lp.id_laporan = ? AND ot.id_user = ?",
            [$idLaporan, (int) $_SESSION['id_user']]
        );
    }
    $laporan = mysqli_fetch_assoc($hasil);
} catch (mysqli_sql_exception $exception) {
    error_log('Gagal memuat bukti pembayaran: ' . $exception->getMessage());
    http_response_code(500);
    exit('Bukti pembayaran gagal dimuat.');
}

if (!$laporan || !preg_match(
    '#\Auploads/bukti-pembayaran/[a-f0-9]{32}\.(?:jpg|png|pdf)\z#',
    $laporan['bukti_transfer']
)) {
    http_response_code(404);
    exit('Bukti pembayaran tidak ditemukan.');
}

$pathFile = dirname(__DIR__) . DIRECTORY_SEPARATOR
    . str_replace('/', DIRECTORY_SEPARATOR, $laporan['bukti_transfer']);
if (!is_file($pathFile) || !is_readable($pathFile)) {
    http_response_code(404);
    exit('File bukti pembayaran tidak ditemukan.');
}

$finfo = finfo_open(FILEINFO_MIME_TYPE);
if ($finfo === false) {
    http_response_code(500);
    exit('Pemeriksa tipe file tidak tersedia.');
}
$mimeType = finfo_file($finfo, $pathFile);
finfo_close($finfo);

if (!in_array($mimeType, ['image/jpeg', 'image/png', 'application/pdf'], true)) {
    http_response_code(415);
    exit('Format file bukti pembayaran tidak didukung.');
}

$ekstensi = pathinfo($pathFile, PATHINFO_EXTENSION);
header('Content-Type: ' . $mimeType);
header('Content-Disposition: attachment; filename="bukti-pembayaran.' . $ekstensi . '"');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: private, no-store');
header('Content-Length: ' . filesize($pathFile));
readfile($pathFile);
exit;
