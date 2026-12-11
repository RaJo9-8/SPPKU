<?php
require_once __DIR__ . '/../../proses/cek_akses.php';
require_role([3]);

$pageTitle = 'Upload Bukti Pembayaran';
require __DIR__ . '/../../layouts/header.php';
?>

<div class="app-layout">
    <?php require __DIR__ . '/../../layouts/sidebar.php'; ?>

    <div class="workspace">
        <?php require __DIR__ . '/../../layouts/navbar.php'; ?>

        <main class="page-content" id="main-content">
            <h1>Upload Bukti Pembayaran</h1>
        </main>
    </div>
</div>
<?php require __DIR__ . '/../../layouts/footer.php'; ?>
