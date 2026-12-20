<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if (
    empty($_SESSION['id_user']) ||
    (int) ($_SESSION['level'] ?? 0) !== 3
) {
    http_response_code(403);
    exit('Akses orang tua diperlukan.');
}

require_once __DIR__ . '/../../koneksi.php';

$pageTitle = 'Dashboard Orang Tua';
$idUser = (int) ($_SESSION['id_user'] ?? 0);
$ringkasan = null;
$dataTagihan = [];
$pesanError = null;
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
    $hasilRingkasan = mysqli_execute_query(
        $koneksi_database,
        "SELECT ot.id_orang_tua,
                COUNT(DISTINCT s.id_siswa) AS total_siswa,
                COUNT(DISTINCT tg.id_tagihan) AS total_tagihan,
                COUNT(DISTINCT CASE WHEN tg.status = 'Belum dibayar' THEN tg.id_tagihan END) AS tagihan_belum_dibayar,
                COUNT(DISTINCT CASE WHEN tg.status = 'Menunggu verifikasi' THEN tg.id_tagihan END) AS tagihan_menunggu
         FROM t_orang_tua AS ot
         LEFT JOIN t_siswa AS s ON s.no_kk = ot.no_kk
         LEFT JOIN t_tagihan AS tg ON tg.id_siswa = s.id_siswa
         WHERE ot.id_user = ?
         GROUP BY ot.id_orang_tua",
        [$idUser]
    );
    $ringkasan = mysqli_fetch_assoc($hasilRingkasan);

    if (!$ringkasan) {
        $pesanError = 'Akun ini belum terhubung dengan data orang tua. Hubungi administrator sekolah.';
    } else {
        $hasilTagihan = mysqli_execute_query(
            $koneksi_database,
            "SELECT tg.bulan, tg.tahun, tg.nominal, tg.jatuh_tempo, tg.status, s.nama AS nama_siswa
             FROM t_tagihan AS tg
             INNER JOIN t_siswa AS s ON s.id_siswa = tg.id_siswa
             INNER JOIN t_orang_tua AS ot ON ot.no_kk = s.no_kk
             WHERE ot.id_user = ?
             ORDER BY tg.tahun DESC, tg.bulan DESC, s.nama
             LIMIT 5",
            [$idUser]
        );

        while ($tagihan = mysqli_fetch_assoc($hasilTagihan)) {
            $dataTagihan[] = $tagihan;
        }
    }
} catch (mysqli_sql_exception $exception) {
    error_log('Gagal memuat dashboard orang tua: ' . $exception->getMessage());
    $pesanError = 'Dashboard gagal dimuat. Silakan coba lagi nanti.';
}

require __DIR__ . '/../../layouts/header.php';
?>

<div class="app-layout">
    <?php require __DIR__ . '/../../layouts/sidebar.php'; ?>

    <div class="workspace">
        <?php require __DIR__ . '/../../layouts/navbar.php'; ?>

        <main class="page-content" id="main-content" aria-label="Dashboard Orang Tua">
            <h1>Dashboard Orang Tua</h1>
            <p>Ringkasan tagihan dan pembayaran siswa yang terhubung dengan akun Anda.</p>

            <?php if ($pesanError !== null): ?>
                <p class="pesan-form error" role="alert">
                    <?= htmlspecialchars($pesanError, ENT_QUOTES, 'UTF-8') ?>
                </p>
            <?php elseif ($ringkasan !== null): ?>
                <div class="dashboard-cards">
                    <article class="dashboard-card">
                        <h2>Total Siswa</h2>
                        <p><?= (int) $ringkasan['total_siswa'] ?></p>
                    </article>
                    <article class="dashboard-card">
                        <h2>Total Tagihan</h2>
                        <p><?= (int) $ringkasan['total_tagihan'] ?></p>
                    </article>
                    <article class="dashboard-card">
                        <h2>Belum Dibayar</h2>
                        <p><?= (int) $ringkasan['tagihan_belum_dibayar'] ?></p>
                    </article>
                    <article class="dashboard-card">
                        <h2>Menunggu Verifikasi</h2>
                        <p><?= (int) $ringkasan['tagihan_menunggu'] ?></p>
                    </article>
                </div>

                <h2>Tagihan Terbaru</h2>
                <div class="tabel-wrap">
                    <table class="tabel-data">
                        <thead>
                            <tr>
                                <th>Periode</th>
                                <th>Nama Siswa</th>
                                <th>Nominal</th>
                                <th>Jatuh Tempo</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!$dataTagihan): ?>
                                <tr><td colspan="5">Belum ada tagihan.</td></tr>
                            <?php else: ?>
                                <?php foreach ($dataTagihan as $tagihan): ?>
                                    <tr>
                                        <td>
                                            <?= htmlspecialchars($daftarBulan[(int) $tagihan['bulan']] ?? (string) $tagihan['bulan'], ENT_QUOTES, 'UTF-8') ?>
                                            <?= (int) $tagihan['tahun'] ?>
                                        </td>
                                        <td><?= htmlspecialchars($tagihan['nama_siswa'], ENT_QUOTES, 'UTF-8') ?></td>
                                        <td>Rp <?= number_format((float) $tagihan['nominal'], 2, ',', '.') ?></td>
                                        <td><?= htmlspecialchars(date('d/m/Y', strtotime($tagihan['jatuh_tempo'])), ENT_QUOTES, 'UTF-8') ?></td>
                                        <td>
                                            <span class="status-tagihan status-<?= strtolower(str_replace(' ', '-', $tagihan['status'])) ?>">
                                                <?= htmlspecialchars($tagihan['status'], ENT_QUOTES, 'UTF-8') ?>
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
