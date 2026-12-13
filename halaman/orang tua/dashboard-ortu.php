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
            <h1>SELAMAT DATANG, <?= strtoupper(htmlspecialchars($_SESSION['nama'] ?? 'Pengguna', ENT_QUOTES, 'UTF-8')) ?></h1>
            <p>Pantau tagihan dan pembayaran SPP anak Anda disini</p>
        </main>
    </div>
</div>
<?php require __DIR__ . '/../../layouts/footer.php'; ?>
