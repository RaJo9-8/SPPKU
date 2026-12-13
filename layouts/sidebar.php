<?php
$level = isset($_SESSION['level']) ? (int) $_SESSION['level'] : 0;
$currentPage = $_GET['page'] ?? '';
$dashboardPage = get_dashboard_page($level);

$menusByLevel = [
    1 => [
        'dashboard' => 'Dashboard',
        'orang_tua' => 'Data Orang Tua',
        'siswa'     => 'Data Siswa',
        'tagihan'   => 'Data Tagihan',
        'tarif'     => 'Data Tarif',
    ],
    2 => [
        'dashboard_bendahara' => 'Dashboard',
        'laporan_pembayaran'  => 'Laporan Pembayaran',
    ],
    3 => [
        'dashboard_ortu'          => 'Dashboard',
        'riwayat_pembayaran'      => 'Riwayat Pembayaran',
        'upload_bukti_pembayaran' => 'Upload Bukti Pembayaran',
    ],
];
$navItems = $menusByLevel[$level] ?? [];
?>
<aside class="sidebar" id="sidebar-menu">
  <a class="brand" href="<?= htmlspecialchars($appBaseUrl . '/routes/index.php?page=' . $dashboardPage, ENT_QUOTES, 'UTF-8') ?>">
    <span class="brand-mark">S</span>
    <span class="brand-copy">
      <strong>SPPKU</strong>
      <small>Batam Center · NPSN 129268</small>
    </span>
  </a>

  <?php if (!empty($navItems)): ?>
  <nav class="sidebar-nav">
    <?php foreach ($navItems as $pageKey => $label): ?>
      <a class="nav-link<?= $currentPage === $pageKey ? ' is-active' : '' ?>" href="<?= htmlspecialchars($appBaseUrl . '/routes/index.php?page=' . $pageKey, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?></a>
    <?php endforeach; ?>
  </nav>
  <?php endif; ?>

</aside>
