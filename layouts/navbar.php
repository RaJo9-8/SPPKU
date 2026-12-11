
<?php
if (empty($_SESSION['token'])) {
  $_SESSION['token'] = bin2hex(random_bytes(32));
}
?>
<header class="profile-bar">
  <button class="profile-name" id="hambtn" type="button" aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="sidebar-menu">≡</button>
  <div class="profile-actions">
    
    <span class="profile-name"><span class="profile-dot" aria-hidden="true"></span><?= htmlspecialchars($_SESSION['nama'] ?? 'Pengguna', ENT_QUOTES, 'UTF-8') ?></span>
    <form class="logout-form" action="<?= htmlspecialchars($appBaseUrl, ENT_QUOTES, 'UTF-8') ?>/routes/index.php?proses=logout" method="post">
      <input type="hidden" name="token" value="<?= htmlspecialchars($_SESSION['token'], ENT_QUOTES, 'UTF-8') ?>">
      <button class="logout-link" type="submit"><span aria-hidden="true">↪</span> Keluar</button>
    </form>
  </div>
</header>
