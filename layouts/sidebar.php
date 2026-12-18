
<aside class="sidebar" id="sidebar-menu" aria-label="Navigasi utama">
  <a class="brand" href="<?= htmlspecialchars($appBaseUrl, ENT_QUOTES, 'UTF-8') ?>/halaman/admin/dashboard.php" aria-label="SPPKU, Dashboard">
    <span class="brand-mark" aria-hidden="true">S</span>
    <span class="brand-copy">
      <strong>SPPKU</strong>
      <small>Batam Center · NPSN 129268</small>
    </span>
  </a>

   <?php if (isset($_SESSION['level']) && (int) $_SESSION['level'] === 1): ?>
  <nav class="sidebar-nav">
    <a class="nav-link" href="<?= htmlspecialchars($appBaseUrl) ?>/routes/index.php?page=dashboard">Dashboard</a>
    <a class="nav-link" href="<?= htmlspecialchars($appBaseUrl) ?>/routes/index.php?page=user">Data User</a>
    <a class="nav-link" href="<?= htmlspecialchars($appBaseUrl) ?>/routes/index.php?page=orang_tua">Data Orang Tua</a>
    <a class="nav-link" href="<?= htmlspecialchars($appBaseUrl) ?>/routes/index.php?page=siswa">Data Siswa</a>
    <a class="nav-link" href="<?= htmlspecialchars($appBaseUrl) ?>/routes/index.php?page=tagihan">Data Tagihan</a>
    <a class="nav-link" href="<?= htmlspecialchars($appBaseUrl) ?>/routes/index.php?page=tarif">Data Tarif</a>
  </nav>

  <?php elseif (isset($_SESSION['level']) && (int) $_SESSION['level'] === 2): ?>
  <nav class="sidebar-nav">
    <a class="nav-link" href="<?= htmlspecialchars($appBaseUrl) ?>/routes/index.php?page=dashboard">Data orang tua</a>
  </nav>

  <?php elseif (isset($_SESSION['level']) && (int) $_SESSION['level'] === 3): ?>
  <nav class="sidebar-nav">
    <a class="nav-link" href="<?= htmlspecialchars($appBaseUrl) ?>/routes/index.php?page=dashboard">Data siswa</a>
  </nav>

  <?php endif; ?>

</aside>
