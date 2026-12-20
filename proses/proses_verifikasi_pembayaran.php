<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once __DIR__ . '/../koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Metode request tidak diizinkan.');
}

if (empty($_SESSION['id_user']) || (int) ($_SESSION['level'] ?? 0) !== 2) {
    http_response_code(403);
    exit('Akses bendahara diperlukan.');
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

$idLaporanInput = $_POST['id_laporan'] ?? '';
$idLaporan = is_string($idLaporanInput)
    ? filter_var($idLaporanInput, FILTER_VALIDATE_INT)
    : false;
$aksi = $_POST['aksi'] ?? '';
$catatan = $_POST['catatan'] ?? '';
$pesan = null;
$transaksiDimulai = false;

try {
    if (
        !$idLaporan ||
        $idLaporan < 1 ||
        !is_string($aksi) ||
        !in_array($aksi, ['setujui', 'tolak'], true) ||
        !is_string($catatan)
    ) {
        throw new DomainException('Data verifikasi tidak valid.');
    }

    $catatan = trim($catatan);
    $hasilHitungKarakter = preg_match_all('/./us', $catatan, $karakterCatatan);
    if ($hasilHitungKarakter === false || $hasilHitungKarakter > 255) {
        throw new DomainException('Catatan maksimal 255 karakter.');
    }
    if ($aksi === 'tolak' && $catatan === '') {
        throw new DomainException('Catatan wajib diisi saat menolak pembayaran.');
    }

    mysqli_begin_transaction($koneksi_database);
    $transaksiDimulai = true;

    $hasilLaporan = mysqli_execute_query(
        $koneksi_database,
        "SELECT lp.id_tagihan, lp.status AS status_laporan, tg.status AS status_tagihan
         FROM t_laporan_pembayaran AS lp
         INNER JOIN t_tagihan AS tg ON tg.id_tagihan = lp.id_tagihan
         WHERE lp.id_laporan = ?
         FOR UPDATE",
        [$idLaporan]
    );
    $laporan = mysqli_fetch_assoc($hasilLaporan);
    if (!$laporan || $laporan['status_laporan'] !== 'Menunggu') {
        throw new DomainException('Laporan tidak ditemukan atau sudah diverifikasi.');
    }
    if ($laporan['status_tagihan'] !== 'Menunggu verifikasi') {
        throw new DomainException('Status tagihan tidak sesuai dengan laporan yang menunggu verifikasi.');
    }

    $statusLaporan = $aksi === 'setujui' ? 'Disetujui' : 'Ditolak';
    $statusTagihan = $aksi === 'setujui' ? 'Lunas' : 'Belum dibayar';
    $catatanSimpan = $catatan === '' ? null : $catatan;

    mysqli_execute_query(
        $koneksi_database,
        'UPDATE t_laporan_pembayaran SET status = ?, catatan = ?
         WHERE id_laporan = ? AND status = \'Menunggu\'',
        [$statusLaporan, $catatanSimpan, $idLaporan]
    );
    if (mysqli_affected_rows($koneksi_database) !== 1) {
        throw new DomainException('Laporan sudah diproses oleh pengguna lain.');
    }

    mysqli_execute_query(
        $koneksi_database,
        'UPDATE t_tagihan SET status = ?
         WHERE id_tagihan = ? AND status = \'Menunggu verifikasi\'',
        [$statusTagihan, $laporan['id_tagihan']]
    );
    if (mysqli_affected_rows($koneksi_database) !== 1) {
        throw new DomainException('Tagihan sudah berubah dan tidak dapat diproses.');
    }

    mysqli_commit($koneksi_database);
    $transaksiDimulai = false;
    $pesan = [
        'jenis' => 'sukses',
        'teks' => $aksi === 'setujui'
            ? 'Pembayaran disetujui dan tagihan ditandai lunas.'
            : 'Pembayaran ditolak. Orang tua dapat mengirim ulang bukti pembayaran.',
    ];
} catch (DomainException $exception) {
    if ($transaksiDimulai) {
        mysqli_rollback($koneksi_database);
    }
    $pesan = ['jenis' => 'error', 'teks' => $exception->getMessage()];
} catch (mysqli_sql_exception $exception) {
    if ($transaksiDimulai) {
        mysqli_rollback($koneksi_database);
    }
    error_log('Gagal memverifikasi laporan pembayaran: ' . $exception->getMessage());
    $pesan = ['jenis' => 'error', 'teks' => 'Verifikasi pembayaran gagal. Silakan coba lagi nanti.'];
}

$_SESSION['flash_verifikasi_pembayaran'] = $pesan;
$appBaseUrl = rtrim(
    str_replace('\\', '/', dirname(dirname($_SERVER['SCRIPT_NAME'] ?? '/routes/index.php'))),
    '/'
);
header('Location: ' . $appBaseUrl . '/routes/index.php?page=laporan_pembayaran');
exit;
