
<aside class="sidebar" id="sidebar-menu" aria-label="Navigasi utama">
  <?php
  $levelSidebar = (int) ($_SESSION['level'] ?? 0);
  $urlDashboard = $levelSidebar === 1
      ? 'dashboard'
      : ($levelSidebar === 2 ? 'dashboard_bendahara' : ($levelSidebar === 3 ? 'dashboard_ortu' : 'dashboard'));
  ?>
  <a class="brand" href="<?= htmlspecialchars($appBaseUrl, ENT_QUOTES, 'UTF-8') ?>/routes/index.php?page=<?= htmlspecialchars($urlDashboard, ENT_QUOTES, 'UTF-8') ?>" aria-label="SPPKU, Dashboard">
    <span class="brand-mark" aria-hidden="true">S</span>
    <span class="brand-copy">
      <strong>SPPKU</strong>
      <small>Batam Center · NPSN 129268</small>
    </span>
  </a>

  <?php if ($levelSidebar === 1): ?>
  <nav class="sidebar-nav">
    <a class="nav-link" href="<?= htmlspecialchars($appBaseUrl) ?>/routes/index.php?page=dashboard">Dashboard</a>
    <a class="nav-link" href="<?= htmlspecialchars($appBaseUrl) ?>/routes/index.php?page=user">Data User</a>
    <a class="nav-link" href="<?= htmlspecialchars($appBaseUrl) ?>/routes/index.php?page=orang_tua">Data Orang Tua</a>
    <a class="nav-link" href="<?= htmlspecialchars($appBaseUrl) ?>/routes/index.php?page=siswa">Data Siswa</a>
    <a class="nav-link" href="<?= htmlspecialchars($appBaseUrl) ?>/routes/index.php?page=tagihan">Data Tagihan</a>
    <a class="nav-link" href="<?= htmlspecialchars($appBaseUrl) ?>/routes/index.php?page=tarif">Data Tarif</a>
  </nav>

  <?php elseif ($levelSidebar === 2): ?>
  <nav class="sidebar-nav">
    <a class="nav-link" href="<?= htmlspecialchars($appBaseUrl, ENT_QUOTES, 'UTF-8') ?>/routes/index.php?page=dashboard_bendahara">Dashboard</a>
    <a class="nav-link" href="<?= htmlspecialchars($appBaseUrl, ENT_QUOTES, 'UTF-8') ?>/routes/index.php?page=laporan_pembayaran">Laporan Pembayaran</a>
  </nav>

  <?php elseif ($levelSidebar === 3): ?>
  <nav class="sidebar-nav">
    <a class="nav-link" href="<?= htmlspecialchars($appBaseUrl, ENT_QUOTES, 'UTF-8') ?>/routes/index.php?page=dashboard_ortu">Dashboard</a>
    <a class="nav-link" href="<?= htmlspecialchars($appBaseUrl, ENT_QUOTES, 'UTF-8') ?>/routes/index.php?page=riwayat_pembayaran">Riwayat Pembayaran</a>
    <a class="nav-link" href="<?= htmlspecialchars($appBaseUrl, ENT_QUOTES, 'UTF-8') ?>/routes/index.php?page=upload_bukti_pembayaran">Upload Bukti Pembayaran</a>
  </nav>

  <?php endif; ?>

</aside>
