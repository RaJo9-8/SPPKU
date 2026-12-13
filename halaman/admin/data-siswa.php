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
            <h1>KELOLA DATA SISWA</h1>
            <p>Tambah, ubah, hapus, dan lihat data siswa.</p>
  
<?php require __DIR__ . '/../../layouts/footer.php'; ?>

