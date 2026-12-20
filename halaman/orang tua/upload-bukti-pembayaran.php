<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if (empty($_SESSION['id_user']) || (int) ($_SESSION['level'] ?? 0) !== 3) {
    http_response_code(403);
    exit('Akses orang tua diperlukan.');
}

require_once __DIR__ . '/../../koneksi.php';

$pageTitle = 'Upload Bukti Pembayaran';
$idUser = (int) $_SESSION['id_user'];
$dataTagihan = [];
$pesanError = null;
$pesan = $_SESSION['flash_laporan_pembayaran'] ?? null;
unset($_SESSION['flash_laporan_pembayaran']);
$zonaWaktu = new DateTimeZone('Asia/Jakarta');
$tanggalHariIni = new DateTimeImmutable('today', $zonaWaktu);
$daftarBulan = [
    1 => 'Januari',
    2 => 'Februari',
    3 => 'Maret',
    4 => 'April',
    5 => 'Mei',
    6 => 'Juni',
    7 => 'Juli',
    8 => 'Agustus',
    9 => 'September',
    10 => 'Oktober',
    11 => 'November',
    12 => 'Desember',
];

try {
    $hasil = mysqli_execute_query(
        $koneksi_database,
        "SELECT tg.id_tagihan, tg.bulan, tg.tahun, tg.nominal, s.nama AS nama_siswa
         FROM t_tagihan AS tg
         INNER JOIN t_siswa AS s ON s.id_siswa = tg.id_siswa
         INNER JOIN t_orang_tua AS ot ON ot.no_kk = s.no_kk
         WHERE ot.id_user = ?
           AND tg.status = 'Belum dibayar'
           AND NOT EXISTS (
               SELECT 1
               FROM t_laporan_pembayaran AS lp
               WHERE lp.id_tagihan = tg.id_tagihan
                 AND lp.status = 'Menunggu'
           )
         ORDER BY tg.tahun DESC, tg.bulan DESC, s.nama",
        [$idUser]
    );

    while ($tagihan = mysqli_fetch_assoc($hasil)) {
        $dataTagihan[] = $tagihan;
    }
} catch (mysqli_sql_exception $exception) {
    error_log('Gagal memuat tagihan untuk upload bukti: ' . $exception->getMessage());
    $pesanError = 'Daftar tagihan gagal dimuat. Silakan coba lagi nanti.';
}

require __DIR__ . '/../../layouts/header.php';
?>

<div class="app-layout">
    <?php require __DIR__ . '/../../layouts/sidebar.php'; ?>

    <div class="workspace">
        <?php require __DIR__ . '/../../layouts/navbar.php'; ?>

        <main class="page-content" id="main-content" aria-label="Upload Bukti Pembayaran">
            <h1>Upload Bukti Pembayaran</h1>
            <p>Pilih tagihan yang sudah dibayar, lalu kirim bukti transfer untuk diverifikasi.</p>

            <?php if ($pesan !== null): ?>
                <p class="pesan-form <?= htmlspecialchars($pesan['jenis'], ENT_QUOTES, 'UTF-8') ?>" role="status">
                    <?= htmlspecialchars($pesan['teks'], ENT_QUOTES, 'UTF-8') ?>
                </p>
            <?php endif; ?>

            <?php if ($pesanError !== null): ?>
                <p class="pesan-form error" role="alert">
                    <?= htmlspecialchars($pesanError, ENT_QUOTES, 'UTF-8') ?>
                </p>
            <?php elseif (!$dataTagihan): ?>
                <p>Belum ada tagihan yang dapat dilaporkan. Tagihan yang sedang menunggu verifikasi tidak dapat dikirim ulang.</p>
                <a class="tombol tombol-utama" href="<?= htmlspecialchars($appBaseUrl, ENT_QUOTES, 'UTF-8') ?>/routes/index.php?page=riwayat_pembayaran">
                    Lihat Riwayat Pembayaran
                </a>
            <?php else: ?>
                <form
                    class="form-pembayaran"
                    action="<?= htmlspecialchars($appBaseUrl, ENT_QUOTES, 'UTF-8') ?>/routes/index.php?proses=laporan_pembayaran"
                    method="post"
                    enctype="multipart/form-data"
                >
                    <input type="hidden" name="token" value="<?= htmlspecialchars($_SESSION['token'], ENT_QUOTES, 'UTF-8') ?>">
                    <input type="hidden" name="MAX_FILE_SIZE" value="5242880">

                    <label for="tagihan">Tagihan</label>
                    <select id="tagihan" name="id_tagihan" required>
                        <option value="">Pilih tagihan</option>
                        <?php foreach ($dataTagihan as $tagihan): ?>
                            <option value="<?= (int) $tagihan['id_tagihan'] ?>">
                                <?= htmlspecialchars($tagihan['nama_siswa'], ENT_QUOTES, 'UTF-8') ?>
                                - <?= htmlspecialchars($daftarBulan[(int) $tagihan['bulan']] ?? (string) $tagihan['bulan'], ENT_QUOTES, 'UTF-8') ?>
                                <?= (int) $tagihan['tahun'] ?>
                                - Rp <?= number_format((float) $tagihan['nominal'], 2, ',', '.') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <label for="tanggal-bayar">Tanggal Pembayaran</label>
                    <input
                        id="tanggal-bayar"
                        type="date"
                        name="tanggal_bayar"
                        max="<?= htmlspecialchars($tanggalHariIni->format('Y-m-d'), ENT_QUOTES, 'UTF-8') ?>"
                        value="<?= htmlspecialchars($tanggalHariIni->format('Y-m-d'), ENT_QUOTES, 'UTF-8') ?>"
                        required
                    >

                    <label for="bukti-transfer">Bukti Transfer</label>
                    <input
                        id="bukti-transfer"
                        type="file"
                        name="bukti_transfer"
                        accept=".jpg,.jpeg,.png,.pdf"
                        required
                    >
                    <small>Format JPG, PNG, atau PDF; ukuran maksimal 5 MB.</small>

                    <button type="submit" class="tombol tombol-utama">Kirim Bukti</button>
                </form>
            <?php endif; ?>
        </main>
    </div>
</div>
<?php require __DIR__ . '/../../layouts/footer.php'; ?>
