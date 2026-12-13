<?php
require_role([2]);
require_once __DIR__ . '/../../proses/cek_akses.php';
require __DIR__ . '/../../layouts/header.php';
$pageTitle = 'SPPKU';
?>

<!-- -----------------------------FRONTEND----------------------- -->
<div class="app-layout">
    <?php require __DIR__ . '/../../layouts/sidebar.php'; ?>

    <div class="workspace">
        <?php require __DIR__ . '/../../layouts/navbar.php'; ?>

        <main class="page-content" id="main-content">
            <h1>LAPORAN PEMBAYARAN</h1>
            <p>Lihat semua laporan pembayaran yang masuk beserta bukti transfernya.</p>
        </main>
    </div>
</div>
<?php require __DIR__ . '/../../layouts/footer.php'; ?>
