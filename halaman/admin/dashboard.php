<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard Admin</title>
  <link rel="stylesheet" href="../../assets/style.css">
  <script src="../../assets/script.js" defer></script>
</head>
<body>
  <div class="app-layout">
    <aside class="sidebar" id="sidebar-menu" aria-label="Navigasi utama">
      <a class="brand" href="dashboard.php" aria-label="SPPKU, Dashboard">
        <span class="brand-mark" aria-hidden="true">S</span>
        <span class="brand-copy">
          <strong>SPPKU</strong>
          <small>Batam Center · NPSN 129268</small>
        </span>
      </a>
      <nav class="sidebar-nav">
        
        <a class="nav-link" href="dashboard.php" aria-current="page">Dashboard</a>
        <a class="nav-link" href="data-siswa.php">Data siswa</a>
        <a class="nav-link" href="data-orang-tua.php">Data orang tua</a>
        <a class="nav-link" href="tarif-spp.php">Tarif SPP</a>
        <a class="nav-link" href="data-spp-siswa.php">Data SPP siswa</a>
      </nav>
    </aside>

    <div class="workspace">
      <header class="profile-bar">
        <button class="profile-name" id="hambtn" type="button" aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="sidebar-menu">≡</button>
        <div class="profile-actions">
          
          <span class="profile-name"><span class="profile-dot" aria-hidden="true"></span>Admin</span>
          <a class="logout-link" href="#keluar"><span aria-hidden="true">↪</span> Keluar</a>
        </div>
      </header>

      <main class="page-content" id="main-content" aria-label="Konten Dashboard">

      </main>

    </div>
  </div>
</body>
</html>