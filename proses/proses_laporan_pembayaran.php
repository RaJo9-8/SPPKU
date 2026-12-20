<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once __DIR__ . '/../koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Metode request tidak diizinkan.');
}

if (empty($_SESSION['id_user']) || (int) ($_SESSION['level'] ?? 0) !== 3) {
    http_response_code(403);
    exit('Akses orang tua diperlukan.');
}

$token = $_POST['token'] ?? '';
if (
    empty($_SESSION['token']) ||
    !is_string($_SESSION['token']) ||
    !is_string($token) ||
    !hash_equals($_SESSION['token'], $token)
) {
    http_response_code(403);
    exit('Sesi formulir tidak valid. Muat ulang halaman dan coba lagi.');
}

$idTagihanInput = $_POST['id_tagihan'] ?? '';
$tanggalBayar = $_POST['tanggal_bayar'] ?? '';
$idTagihan = is_string($idTagihanInput)
    ? filter_var($idTagihanInput, FILTER_VALIDATE_INT)
    : false;
$idUser = (int) $_SESSION['id_user'];
$pesan = null;
$transaksiDimulai = false;
$pathBuktiTersimpan = null;

try {
    if (!$idTagihan || $idTagihan < 1 || !is_string($tanggalBayar)) {
        throw new DomainException('Pilih tagihan dan tanggal pembayaran yang valid.');
    }

    $zonaWaktu = new DateTimeZone('Asia/Jakarta');
    $tanggal = DateTimeImmutable::createFromFormat('!Y-m-d', $tanggalBayar, $zonaWaktu);
    $kesalahanTanggal = DateTimeImmutable::getLastErrors();
    if (
        !$tanggal ||
        ($kesalahanTanggal !== false && ($kesalahanTanggal['warning_count'] > 0 || $kesalahanTanggal['error_count'] > 0)) ||
        $tanggal->format('Y-m-d') !== $tanggalBayar ||
        $tanggal > new DateTimeImmutable('today', $zonaWaktu)
    ) {
        throw new DomainException('Tanggal pembayaran tidak valid atau berada di masa depan.');
    }

    $file = $_FILES['bukti_transfer'] ?? null;
    if (
        !is_array($file) ||
        !isset($file['error'], $file['tmp_name'], $file['size']) ||
        !is_int($file['error']) ||
        !is_string($file['tmp_name']) ||
        !is_int($file['size'])
    ) {
        throw new DomainException('Pilih file bukti pembayaran terlebih dahulu.');
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $pesanUpload = [
            UPLOAD_ERR_INI_SIZE => 'Ukuran file melebihi batas server.',
            UPLOAD_ERR_FORM_SIZE => 'Ukuran file melebihi batas 5 MB.',
            UPLOAD_ERR_PARTIAL => 'File hanya terunggah sebagian. Silakan coba lagi.',
            UPLOAD_ERR_NO_FILE => 'Pilih file bukti pembayaran terlebih dahulu.',
        ];
        throw new DomainException($pesanUpload[$file['error']] ?? 'File gagal diunggah. Silakan coba lagi.');
    }
    if ($file['size'] < 1 || $file['size'] > 5 * 1024 * 1024) {
        throw new DomainException('Ukuran bukti pembayaran maksimal 5 MB.');
    }
    if (!is_string($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
        throw new DomainException('File unggahan tidak valid. Silakan pilih ulang bukti pembayaran.');
    }

    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    if ($finfo === false) {
        throw new RuntimeException('Pemeriksa tipe file tidak tersedia.');
    }
    $mimeType = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    $ekstensiBerdasarkanMime = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'application/pdf' => 'pdf',
    ];
    if (!is_string($mimeType) || !isset($ekstensiBerdasarkanMime[$mimeType])) {
        throw new DomainException('Format bukti harus JPG, PNG, atau PDF.');
    }

    mysqli_begin_transaction($koneksi_database);
    $transaksiDimulai = true;

    $hasilTagihan = mysqli_execute_query(
        $koneksi_database,
        "SELECT tg.nominal, tg.status, ot.id_orang_tua
         FROM t_tagihan AS tg
         INNER JOIN t_siswa AS s ON s.id_siswa = tg.id_siswa
         INNER JOIN t_orang_tua AS ot ON ot.no_kk = s.no_kk
         WHERE tg.id_tagihan = ? AND ot.id_user = ?
         FOR UPDATE",
        [$idTagihan, $idUser]
    );
    $tagihan = mysqli_fetch_assoc($hasilTagihan);
    if (!$tagihan || $tagihan['status'] !== 'Belum dibayar') {
        throw new DomainException('Tagihan tidak ditemukan atau tidak tersedia untuk dilaporkan.');
    }

    $hasilLaporanMenunggu = mysqli_execute_query(
        $koneksi_database,
        "SELECT id_laporan
         FROM t_laporan_pembayaran
         WHERE id_tagihan = ? AND status = 'Menunggu'
         LIMIT 1",
        [$idTagihan]
    );
    if (mysqli_fetch_assoc($hasilLaporanMenunggu)) {
        throw new DomainException('Tagihan ini sudah memiliki laporan yang menunggu verifikasi.');
    }

    $direktoriBukti = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'uploads'
        . DIRECTORY_SEPARATOR . 'bukti-pembayaran';
    if (!is_dir($direktoriBukti) && !mkdir($direktoriBukti, 0750, true) && !is_dir($direktoriBukti)) {
        throw new RuntimeException('Direktori penyimpanan bukti pembayaran gagal dibuat.');
    }

    $namaFile = bin2hex(random_bytes(16)) . '.' . $ekstensiBerdasarkanMime[$mimeType];
    $pathAbsolut = $direktoriBukti . DIRECTORY_SEPARATOR . $namaFile;
    if (!move_uploaded_file($file['tmp_name'], $pathAbsolut)) {
        throw new RuntimeException('File bukti pembayaran gagal dipindahkan ke penyimpanan.');
    }

    $pathBuktiTersimpan = 'uploads/bukti-pembayaran/' . $namaFile;
    mysqli_execute_query(
        $koneksi_database,
        "INSERT INTO t_laporan_pembayaran
            (id_tagihan, id_orang_tua, tanggal_bayar, bukti_transfer, status, nominal)
         VALUES (?, ?, ?, ?, 'Menunggu', ?)",
        [
            $idTagihan,
            $tagihan['id_orang_tua'],
            $tanggal->format('Y-m-d'),
            $pathBuktiTersimpan,
            $tagihan['nominal'],
        ]
    );
    mysqli_execute_query(
        $koneksi_database,
        "UPDATE t_tagihan SET status = 'Menunggu verifikasi'
         WHERE id_tagihan = ? AND status = 'Belum dibayar'",
        [$idTagihan]
    );

    mysqli_commit($koneksi_database);
    $transaksiDimulai = false;
    $pesan = ['jenis' => 'sukses', 'teks' => 'Bukti pembayaran berhasil dikirim dan menunggu verifikasi.'];
} catch (DomainException $exception) {
    if ($transaksiDimulai) {
        mysqli_rollback($koneksi_database);
    }
    if ($pathBuktiTersimpan !== null) {
        $pathGagal = dirname(__DIR__) . DIRECTORY_SEPARATOR
            . str_replace('/', DIRECTORY_SEPARATOR, $pathBuktiTersimpan);
        if (is_file($pathGagal) && !unlink($pathGagal)) {
            error_log('Gagal membersihkan file bukti setelah transaksi dibatalkan: ' . $pathGagal);
        }
    }
    $pesan = ['jenis' => 'error', 'teks' => $exception->getMessage()];
} catch (mysqli_sql_exception | RuntimeException $exception) {
    if ($transaksiDimulai) {
        mysqli_rollback($koneksi_database);
    }
    if ($pathBuktiTersimpan !== null) {
        $pathGagal = dirname(__DIR__) . DIRECTORY_SEPARATOR
            . str_replace('/', DIRECTORY_SEPARATOR, $pathBuktiTersimpan);
        if (is_file($pathGagal) && !unlink($pathGagal)) {
            error_log('Gagal membersihkan file bukti setelah transaksi gagal: ' . $pathGagal);
        }
    }
    error_log('Gagal menyimpan laporan pembayaran: ' . $exception->getMessage());
    $pesan = ['jenis' => 'error', 'teks' => 'Bukti pembayaran gagal disimpan. Silakan coba lagi nanti.'];
}

$_SESSION['flash_laporan_pembayaran'] = $pesan;
$appBaseUrl = rtrim(
    str_replace('\\', '/', dirname(dirname($_SERVER['SCRIPT_NAME'] ?? '/routes/index.php'))),
    '/'
);
header('Location: ' . $appBaseUrl . '/routes/index.php?page=upload_bukti_pembayaran');
exit;
