<?php
require_role([1]);
require_once __DIR__ . '/../../proses/cek_akses.php';
require __DIR__ . '/../../layouts/header.php';

$pageTitle = 'Dashboard Admin';
?>

<!-- -----------------------------FRONTEND----------------------- -->
<div class="app-layout">
    <?php require __DIR__ . '/../../layouts/sidebar.php'; ?>

    <div class="workspace">
        <?php require __DIR__ . '/../../layouts/navbar.php'; ?>

        <main class="page-content" id="main-content">
            <h1>KELOLA TARIF SPP</h1>
            <p>Atur tarif SPP per tingkat kelas dan tahun ajaran.</p
  
<?php require __DIR__ . '/../../layouts/footer.php'; ?>

