<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if (empty($_SESSION['id_user']) || (int) ($_SESSION['level'] ?? 0) !== 3) {
    http_response_code(403);
    exit('Akses orang tua diperlukan.');
}

require_once __DIR__ . '/../../koneksi.php';

$pageTitle = 'Riwayat Pembayaran';
$idUser = (int) $_SESSION['id_user'];
$dataLaporan = [];
$pesanError = null;
$pesan = $_SESSION['flash_laporan_pembayaran'] ?? null;
unset($_SESSION['flash_laporan_pembayaran']);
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
        "SELECT lp.id_laporan, lp.tanggal_bayar, lp.bukti_transfer, lp.status,
                lp.waktu_lapor, lp.catatan, lp.nominal, tg.bulan, tg.tahun,
                s.nama AS nama_siswa
         FROM t_laporan_pembayaran AS lp
         INNER JOIN t_tagihan AS tg ON tg.id_tagihan = lp.id_tagihan
         INNER JOIN t_siswa AS s ON s.id_siswa = tg.id_siswa
         INNER JOIN t_orang_tua AS ot ON ot.id_orang_tua = lp.id_orang_tua
         WHERE ot.id_user = ?
         ORDER BY lp.waktu_lapor DESC, lp.id_laporan DESC",
        [$idUser]
    );

    while ($laporan = mysqli_fetch_assoc($hasil)) {
        $dataLaporan[] = $laporan;
    }
} catch (mysqli_sql_exception $exception) {
    error_log('Gagal memuat riwayat pembayaran orang tua: ' . $exception->getMessage());
    $pesanError = 'Riwayat pembayaran gagal dimuat. Silakan coba lagi nanti.';
}

require __DIR__ . '/../../layouts/header.php';
?>

<div class="app-layout">
    <?php require __DIR__ . '/../../layouts/sidebar.php'; ?>

    <div class="workspace">
        <?php require __DIR__ . '/../../layouts/navbar.php'; ?>

        <main class="page-content" id="main-content" aria-label="Riwayat Pembayaran">
            <h1>Riwayat Pembayaran</h1>
            <p>Laporan pembayaran untuk siswa yang terhubung dengan akun Anda.</p>

            <?php if ($pesan !== null): ?>
                <p class="pesan-form <?= htmlspecialchars($pesan['jenis'], ENT_QUOTES, 'UTF-8') ?>" role="status">
                    <?= htmlspecialchars($pesan['teks'], ENT_QUOTES, 'UTF-8') ?>
                </p>
            <?php endif; ?>

            <?php if ($pesanError !== null): ?>
                <p class="pesan-form error" role="alert">
                    <?= htmlspecialchars($pesanError, ENT_QUOTES, 'UTF-8') ?>
                </p>
            <?php else: ?>
                <div class="tabel-wrap">
                    <table class="tabel-data">
                        <thead>
                            <tr>
                                <th>Tanggal Bayar</th>
                                <th>Periode</th>
                                <th>Siswa</th>
                                <th>Nominal</th>
                                <th>Bukti</th>
                                <th>Status</th>
                                <th>Catatan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!$dataLaporan): ?>
                                <tr><td colspan="7">Belum ada laporan pembayaran.</td></tr>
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
                                        <td><?= htmlspecialchars(date('d/m/Y', strtotime($laporan['tanggal_bayar'])), ENT_QUOTES, 'UTF-8') ?></td>
                                        <td>
                                            <?= htmlspecialchars($daftarBulan[(int) $laporan['bulan']] ?? (string) $laporan['bulan'], ENT_QUOTES, 'UTF-8') ?>
                                            <?= (int) $laporan['tahun'] ?>
                                        </td>
                                        <td><?= htmlspecialchars($laporan['nama_siswa'], ENT_QUOTES, 'UTF-8') ?></td>
                                        <td>Rp <?= number_format((float) $laporan['nominal'], 2, ',', '.') ?></td>
                                        <td>
                                            <a href="<?= htmlspecialchars($appBaseUrl, ENT_QUOTES, 'UTF-8') ?>/routes/index.php?page=bukti_pembayaran&amp;id=<?= (int) $laporan['id_laporan'] ?>">
                                                Unduh bukti
                                            </a>
                                        </td>
                                        <td>
                                            <span class="status-tagihan status-<?= $kelasStatus ?>">
                                                <?= htmlspecialchars($laporan['status'], ENT_QUOTES, 'UTF-8') ?>
                                            </span>
                                        </td>
                                        <td><?= htmlspecialchars($laporan['catatan'] ?? '-', ENT_QUOTES, 'UTF-8') ?></td>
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
