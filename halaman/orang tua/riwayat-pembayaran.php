<?php
require_role([3]);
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
            <h1>STATUS & RIWAYAT PEMBAYARAN</h1>
            <p>Periksa riwayat pembayaran SPP anak Anda.</p>
        </main>
    </div>
</div>
<?php require __DIR__ . '/../../layouts/footer.php'; ?>
