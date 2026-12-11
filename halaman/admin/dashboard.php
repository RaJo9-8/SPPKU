<?php
require_once __DIR__ . '/../../proses/cek_akses.php';
require_role([1]);

$pageTitle = 'Dashboard Admin';
require __DIR__ . '/../../layouts/header.php';
?>

<div class="app-layout">
    <?php require __DIR__ . '/../../layouts/sidebar.php'; ?>

    <div class="workspace">
        <?php require __DIR__ . '/../../layouts/navbar.php'; ?>

        <main class="page-content" id="main-content">
            <h1>Dashboard Admin</h1>
            <p>Selamat datang di aplikasi SPPKU.</p>

            <div class="dashboard-cards">
                <article class="dashboard-card">
                    <h2>Total Siswa</h2>
                    <p>250</p>
                </article>

                <article class="dashboard-card">
                    <h2>Total Orang Tua</h2>
                    <p>200</p>
                </article>

                <article class="dashboard-card">
                    <h2>Total Tagihan</h2>
                    <p>250</p>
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
