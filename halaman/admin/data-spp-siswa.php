<?php
require_role([1]);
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
            <h1>DATA TAGIHAN SPP SISWA</h1>
            <p>Tambahkan tagihna yang perlu dilunasi.</p>
  
<?php require __DIR__ . '/../../layouts/footer.php'; ?>

