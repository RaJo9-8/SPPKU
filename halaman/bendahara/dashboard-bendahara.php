<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if (empty($_SESSION['id_user']) || (int) ($_SESSION['level'] ?? 0) !== 2) {
    http_response_code(403);
    exit('Akses bendahara diperlukan.');
}

require_once __DIR__ . '/../../koneksi.php';

$pageTitle = 'Dashboard Bendahara';
$ringkasan = null;
$dataLaporan = [];
$pesanError = null;

try {
    $hasilRingkasan = mysqli_query(
        $koneksi_database,
        "SELECT COUNT(*) AS total_laporan,
                COALESCE(SUM(status = 'Menunggu'), 0) AS menunggu,
                COALESCE(SUM(status = 'Disetujui'), 0) AS disetujui,
                COALESCE(SUM(status = 'Ditolak'), 0) AS ditolak
         FROM t_laporan_pembayaran"
    );
    $ringkasan = mysqli_fetch_assoc($hasilRingkasan);

    $hasilLaporan = mysqli_query(
        $koneksi_database,
        "SELECT lp.id_laporan, lp.tanggal_bayar, lp.waktu_lapor, lp.nominal, lp.status,
                tg.bulan, tg.tahun, s.nama AS nama_siswa, u.nama AS nama_orang_tua
         FROM t_laporan_pembayaran AS lp
         INNER JOIN t_tagihan AS tg ON tg.id_tagihan = lp.id_tagihan
         INNER JOIN t_siswa AS s ON s.id_siswa = tg.id_siswa
         INNER JOIN t_orang_tua AS ot ON ot.id_orang_tua = lp.id_orang_tua
         INNER JOIN t_user AS u ON u.id_user = ot.id_user
         ORDER BY CASE lp.status
                    WHEN 'Menunggu' THEN 0
                    WHEN 'Ditolak' THEN 1
                    ELSE 2
                  END,
                  lp.waktu_lapor DESC,
                  lp.id_laporan DESC
         LIMIT 5"
    );

    while ($laporan = mysqli_fetch_assoc($hasilLaporan)) {
        $dataLaporan[] = $laporan;
    }
} catch (mysqli_sql_exception $exception) {
    error_log('Gagal memuat dashboard bendahara: ' . $exception->getMessage());
    $pesanError = 'Dashboard gagal dimuat. Silakan coba lagi nanti.';
}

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

require __DIR__ . '/../../layouts/header.php';
?>

<div class="app-layout">
    <?php require __DIR__ . '/../../layouts/sidebar.php'; ?>

    <div class="workspace">
        <?php require __DIR__ . '/../../layouts/navbar.php'; ?>

        <main class="page-content" id="main-content" aria-label="Dashboard Bendahara">
            <h1>Dashboard Bendahara</h1>
            <p>Kelola laporan bukti pembayaran yang dikirim oleh orang tua.</p>

            <?php if ($pesanError !== null): ?>
                <p class="pesan-form error" role="alert">
                    <?= htmlspecialchars($pesanError, ENT_QUOTES, 'UTF-8') ?>
                </p>
            <?php elseif ($ringkasan !== null): ?>
                <div class="dashboard-cards">
                    <article class="dashboard-card">
                        <h2>Total Laporan</h2>
                        <p><?= (int) $ringkasan['total_laporan'] ?></p>
                    </article>
                    <article class="dashboard-card">
                        <h2>Menunggu Verifikasi</h2>
                        <p><?= (int) $ringkasan['menunggu'] ?></p>
                    </article>
                    <article class="dashboard-card">
                        <h2>Disetujui</h2>
                        <p><?= (int) $ringkasan['disetujui'] ?></p>
                    </article>
                    <article class="dashboard-card">
                        <h2>Ditolak</h2>
                        <p><?= (int) $ringkasan['ditolak'] ?></p>
                    </article>
                </div>

                <h2>Laporan Pembayaran Terbaru</h2>
                <p>
                    <a class="tombol tombol-utama" href="<?= htmlspecialchars($appBaseUrl, ENT_QUOTES, 'UTF-8') ?>/routes/index.php?page=laporan_pembayaran">
                        Buka Daftar Laporan
                    </a>
                </p>
                <div class="tabel-wrap">
                    <table class="tabel-data">
                        <thead>
                            <tr>
                                <th>Waktu Lapor</th>
                                <th>Periode</th>
                                <th>Siswa</th>
                                <th>Orang Tua</th>
                                <th>Nominal</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!$dataLaporan): ?>
                                <tr><td colspan="6">Belum ada laporan pembayaran.</td></tr>
                            <?php else: ?>
                                <?php foreach ($dataLaporan as $laporan): ?>
                                    <?php
                                    $kelasStatus = [
                                        'Menunggu' => 'menunggu',
                                        'Disetujui' => 'disetujui',
                                        'Ditolak' => 'ditolak',
                                    ][$laporan['status']] ?? 'menunggu';
                                    ?>
                                    <tr>
                                        <td><?= htmlspecialchars(date('d/m/Y H:i', strtotime($laporan['waktu_lapor'])), ENT_QUOTES, 'UTF-8') ?></td>
                                        <td>
                                            <?= htmlspecialchars($daftarBulan[(int) $laporan['bulan']] ?? (string) $laporan['bulan'], ENT_QUOTES, 'UTF-8') ?>
                                            <?= (int) $laporan['tahun'] ?>
                                        </td>
                                        <td><?= htmlspecialchars($laporan['nama_siswa'], ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><?= htmlspecialchars($laporan['nama_orang_tua'], ENT_QUOTES, 'UTF-8') ?></td>
                                        <td>Rp <?= number_format((float) $laporan['nominal'], 2, ',', '.') ?></td>
                                        <td>
                                            <span class="status-tagihan status-<?= $kelasStatus ?>">
                                                <?= htmlspecialchars($laporan['status'], ENT_QUOTES, 'UTF-8') ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </main>
    </div>
</div>
<?php require __DIR__ . '/../../layouts/footer.php'; ?>
