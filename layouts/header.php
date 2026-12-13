<?php
require_once __DIR__ . '/../proses/cek_akses.php';
$appBaseUrl = get_app_base_url();
$pageTitle = $pageTitle ?? 'SPPKU';
?>

<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
  <link rel="stylesheet" href="<?= htmlspecialchars($appBaseUrl, ENT_QUOTES, 'UTF-8') ?>/assets/style.css?v=<?= filemtime(__DIR__ . '/../assets/style.css') ?>">
  <script src="<?= htmlspecialchars($appBaseUrl, ENT_QUOTES, 'UTF-8') ?>/assets/script.js" defer></script>
</head>
<body>