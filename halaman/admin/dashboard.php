
<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if (empty($_SESSION['id_user']) || (int) ($_SESSION['level'] ?? 0) !== 1) {
    http_response_code(403);
    exit('Akses admin diperlukan.');
}

require_once __DIR__ . '/../../koneksi.php';

$pageTitle = 'Dashboard Admin';
$ringkasan = null;
$pesanError = null;

try {
    $hasil = mysqli_query(
        $koneksi_database,
        "SELECT
            (SELECT COUNT(*) FROM t_siswa) AS total_siswa,
            (SELECT COUNT(*) FROM t_orang_tua) AS total_orang_tua,
            (SELECT COUNT(*) FROM t_tagihan) AS total_tagihan,
            (SELECT COUNT(*) FROM t_tagihan WHERE status = 'Menunggu verifikasi') AS pembayaran_menunggu"
    );
    $ringkasan = mysqli_fetch_assoc($hasil);
} catch (mysqli_sql_exception $exception) {
    error_log('Gagal memuat ringkasan dashboard admin: ' . $exception->getMessage());
    $pesanError = 'Ringkasan dashboard gagal dimuat. Silakan coba lagi nanti.';
}

require __DIR__ . '/../../layouts/header.php';
?>

<div class="app-layout">
    <?php require __DIR__ . '/../../layouts/sidebar.php'; ?>

    <div class="workspace">
        <?php require __DIR__ . '/../../layouts/navbar.php'; ?>

        <main class="page-content" id="main-content" aria-label="Konten Dashboard">
            <h1>Dashboard Admin</h1>
            <p>Selamat datang di aplikasi SPPKU.</p>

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
                    <h2>Total Orang Tua</h2>
                    <p><?= (int) $ringkasan['total_orang_tua'] ?></p>
                </article>

                <article class="dashboard-card">
                    <h2>Total Tagihan</h2>
                    <p><?= (int) $ringkasan['total_tagihan'] ?></p>
                </article>

                <article class="dashboard-card">
                    <h2>Pembayaran Menunggu</h2>
                    <p><?= (int) $ringkasan['pembayaran_menunggu'] ?></p>
                </article>
              </div>
            <?php endif; ?>
        </main>
    </div>
</div>
<?php require __DIR__ . '/../../layouts/footer.php'; ?>
