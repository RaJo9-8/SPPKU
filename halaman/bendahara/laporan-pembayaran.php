<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if (empty($_SESSION['id_user']) || (int) ($_SESSION['level'] ?? 0) !== 2) {
    http_response_code(403);
    exit('Akses bendahara diperlukan.');
}

require_once __DIR__ . '/../../koneksi.php';

$pageTitle = 'Laporan Pembayaran';
$filterStatus = isset($_GET['status']) && is_string($_GET['status'])
    ? trim($_GET['status'])
    : '';
$daftarStatus = ['Menunggu', 'Disetujui', 'Ditolak'];
$dataLaporan = [];
$pesanError = null;
$pesan = $_SESSION['flash_verifikasi_pembayaran'] ?? null;
unset($_SESSION['flash_verifikasi_pembayaran']);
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

if ($filterStatus !== '' && !in_array($filterStatus, $daftarStatus, true)) {
    $pesanError = 'Filter status tidak valid.';
}

try {
    if ($pesanError === null) {
        $kondisiStatus = $filterStatus === '' ? '' : 'WHERE lp.status = ?';
        $parameter = $filterStatus === '' ? [] : [$filterStatus];
        $hasil = mysqli_execute_query(
            $koneksi_database,
            "SELECT lp.id_laporan, lp.tanggal_bayar, lp.waktu_lapor, lp.nominal,
                    lp.status, lp.catatan, lp.bukti_transfer,
                    tg.bulan, tg.tahun, s.nama AS nama_siswa, s.nis,
                    u.nama AS nama_orang_tua
             FROM t_laporan_pembayaran AS lp
             INNER JOIN t_tagihan AS tg ON tg.id_tagihan = lp.id_tagihan
             INNER JOIN t_siswa AS s ON s.id_siswa = tg.id_siswa
             INNER JOIN t_orang_tua AS ot ON ot.id_orang_tua = lp.id_orang_tua
             INNER JOIN t_user AS u ON u.id_user = ot.id_user
             {$kondisiStatus}
             ORDER BY CASE lp.status
                        WHEN 'Menunggu' THEN 0
                        WHEN 'Ditolak' THEN 1
                        ELSE 2
                      END,
                      lp.waktu_lapor DESC,
                      lp.id_laporan DESC",
            $parameter
        );

        while ($laporan = mysqli_fetch_assoc($hasil)) {
            $dataLaporan[] = $laporan;
        }
    }
} catch (mysqli_sql_exception $exception) {
    error_log('Gagal memuat daftar laporan pembayaran: ' . $exception->getMessage());
    $pesanError = 'Daftar laporan pembayaran gagal dimuat. Silakan coba lagi nanti.';
}

require __DIR__ . '/../../layouts/header.php';
?>

<div class="app-layout">
    <?php require __DIR__ . '/../../layouts/sidebar.php'; ?>

    <div class="workspace">
        <?php require __DIR__ . '/../../layouts/navbar.php'; ?>

        <main class="page-content" id="main-content" aria-label="Laporan Pembayaran">
            <h1>Laporan Pembayaran</h1>
            <p>Tinjau bukti pembayaran dan perbarui status tagihan.</p>

            <?php if ($pesan !== null): ?>
                <p class="pesan-form <?= htmlspecialchars($pesan['jenis'], ENT_QUOTES, 'UTF-8') ?>" role="status">
                    <?= htmlspecialchars($pesan['teks'], ENT_QUOTES, 'UTF-8') ?>
                </p>
            <?php endif; ?>

            <form class="filter-tagihan" action="<?= htmlspecialchars($appBaseUrl, ENT_QUOTES, 'UTF-8') ?>/routes/index.php" method="get">
                <input type="hidden" name="page" value="laporan_pembayaran">
                <label for="filter-status">Status
                    <select id="filter-status" name="status">
                        <option value="">Semua status</option>
                        <?php foreach ($daftarStatus as $status): ?>
                            <option value="<?= htmlspecialchars($status, ENT_QUOTES, 'UTF-8') ?>" <?= $status === $filterStatus ? 'selected' : '' ?>>
                                <?= htmlspecialchars($status, ENT_QUOTES, 'UTF-8') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <button type="submit" class="tombol tombol-utama">Terapkan</button>
            </form>

            <?php if ($pesanError !== null): ?>
                <p class="pesan-form error" role="alert">
                    <?= htmlspecialchars($pesanError, ENT_QUOTES, 'UTF-8') ?>
                </p>
            <?php else: ?>
                <div class="tabel-wrap">
                    <table class="tabel-data tabel-laporan-pembayaran">
                        <thead>
                            <tr>
                                <th>Waktu Lapor</th>
                                <th>Tanggal Bayar</th>
                                <th>Periode</th>
                                <th>Siswa / NIS</th>
                                <th>Orang Tua</th>
                                <th>Nominal</th>
                                <th>Bukti</th>
                                <th>Status</th>
                                <th>Catatan / Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!$dataLaporan): ?>
                                <tr><td colspan="9">Tidak ada laporan untuk status yang dipilih.</td></tr>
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
                                        <td><?= htmlspecialchars(date('d/m/Y', strtotime($laporan['tanggal_bayar'])), ENT_QUOTES, 'UTF-8') ?></td>
                                        <td>
                                            <?= htmlspecialchars($daftarBulan[(int) $laporan['bulan']] ?? (string) $laporan['bulan'], ENT_QUOTES, 'UTF-8') ?>
                                            <?= (int) $laporan['tahun'] ?>
                                        </td>
                                        <td>
                                            <?= htmlspecialchars($laporan['nama_siswa'], ENT_QUOTES, 'UTF-8') ?>
                                            <small><?= htmlspecialchars($laporan['nis'], ENT_QUOTES, 'UTF-8') ?></small>
                                        </td>
                                        <td><?= htmlspecialchars($laporan['nama_orang_tua'], ENT_QUOTES, 'UTF-8') ?></td>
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
                                        <td>
                                            <?php if ($laporan['status'] === 'Menunggu'): ?>
                                                <form
                                                    class="form-verifikasi"
                                                    action="<?= htmlspecialchars($appBaseUrl, ENT_QUOTES, 'UTF-8') ?>/routes/index.php?proses=verifikasi_pembayaran"
                                                    method="post"
                                                >
                                                    <input type="hidden" name="token" value="<?= htmlspecialchars($_SESSION['token'], ENT_QUOTES, 'UTF-8') ?>">
                                                    <input type="hidden" name="id_laporan" value="<?= (int) $laporan['id_laporan'] ?>">
                                                    <label for="catatan-<?= (int) $laporan['id_laporan'] ?>">
                                                        Catatan (wajib jika ditolak)
                                                    </label>
                                                    <textarea
                                                        id="catatan-<?= (int) $laporan['id_laporan'] ?>"
                                                        name="catatan"
                                                        maxlength="255"
                                                        rows="2"
                                                    ><?= htmlspecialchars($laporan['catatan'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
                                                    <div class="aksi-verifikasi">
                                                        <button type="submit" name="aksi" value="setujui" class="tombol tombol-utama">
                                                            Setujui
                                                        </button>
                                                        <button type="submit" name="aksi" value="tolak" class="tombol tombol-tolak">
                                                            Tolak
                                                        </button>
                                                    </div>
                                                </form>
                                            <?php else: ?>
                                                <?= htmlspecialchars($laporan['catatan'] ?? '-', ENT_QUOTES, 'UTF-8') ?>
                                            <?php endif; ?>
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
