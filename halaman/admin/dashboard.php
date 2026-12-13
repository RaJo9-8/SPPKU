<?php
require_once __DIR__ . '/../../proses/cek_akses.php';
require_once __DIR__ . '/../../koneksi.php';
require __DIR__ . '/../../layouts/header.php';
require_role([1]);

$pageTitle = 'SPPKU';

// AMBIL JUMLAH DARI DATABASE UNTUK DISIMPAN KE VARIABEL
$totalSiswa = mysqli_fetch_assoc(
    mysqli_query($koneksi_database, 'SELECT COUNT(*) AS jumlah FROM t_siswa')
)['jumlah'];

$totalOrangTua = mysqli_fetch_assoc(
    mysqli_query($koneksi_database, 'SELECT COUNT(*) AS jumlah FROM t_orang_tua')
)['jumlah'];

$totalTagihan = mysqli_fetch_assoc(
    mysqli_query($koneksi_database, 'SELECT COUNT(*) AS jumlah FROM t_tagihan')
)['jumlah'];

?>

<!-- -----------------------------FRONTEND----------------------- -->
<div class="app-layout">
    <?php require __DIR__ . '/../../layouts/sidebar.php'; ?>

    <div class="workspace">
        <?php require __DIR__ . '/../../layouts/navbar.php'; ?>

        <main class="page-content" id="main-content">
            <h1>SELAMAT DATANG, ADMIN</h1>
            <p>Selamat datang di aplikasi SPPKU.</p>

            <div class="dashboard-cards">
                <article class="dashboard-card">
                    <h2>Total Siswa</h2>
                    <p><?= htmlspecialchars($totalSiswa) ?></p>
                </article>

                <article class="dashboard-card">
                    <h2>Total Orang Tua</h2>
                    <p><?= htmlspecialchars($totalOrangTua) ?></p>
                </article>

                <article class="dashboard-card">
                    <h2>Total Tagihan</h2>
                    <p><?= htmlspecialchars($totalTagihan) ?></p>
                </article>

                <article class="dashboard-card">
                    <h2>Pembayaran Menunggu</h2>
                    <p>15</p>
                </article>
            </div>
        </main>

    </div>
</div>
<?php require __DIR__ . '/../../layouts/footer.php'; ?>
