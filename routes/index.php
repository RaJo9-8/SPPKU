<?php

require_once __DIR__ . "/../proses/cek_akses.php";
include_once __DIR__ . "/../koneksi.php";

if (isset($_GET['page'])) {
    $page = $_GET['page'];

    $publicPages = [
        'login' => __DIR__ . "/../halaman/login.php",
        'otp'   => __DIR__ . "/../halaman/otp.php",
    ];

    $protectedPages = [
        // ID LEVEL SATU UNTUK ADMIN
        'dashboard'               => ['file' => __DIR__ . "/../halaman/admin/dashboard.php", 'roles' => [1]],
        'siswa'                   => ['file' => __DIR__ . "/../halaman/admin/data-siswa.php", 'roles' => [1]],
        'tagihan'                 => ['file' => __DIR__ . "/../halaman/admin/data-spp-siswa.php", 'roles' => [1]],
        'orang_tua'               => ['file' => __DIR__ . "/../halaman/admin/data-orang-tua.php", 'roles' => [1]],
        'tarif'                   => ['file' => __DIR__ . "/../halaman/admin/tarif-spp.php", 'roles' => [1]],

        // ID LEVEL DUA UNTUK BENDARA
        'dashboard_bendahara'     => ['file' => __DIR__ . "/../halaman/bendahara/dashboard-bendahara.php", 'roles' => [2]],
        'laporan_pembayaran'      => ['file' => __DIR__ . "/../halaman/bendahara/laporan-pembayaran.php", 'roles' => [2]],

        // ID LEVEL TIGA UNTUK ORANG TUA
        'dashboard_ortu'          => ['file' => __DIR__ . "/../halaman/orang tua/dashboard-ortu.php", 'roles' => [3]],
        'riwayat_pembayaran'      => ['file' => __DIR__ . "/../halaman/orang tua/riwayat-pembayaran.php", 'roles' => [3]],
        'upload_bukti_pembayaran' => ['file' => __DIR__ . "/../halaman/orang tua/upload-bukti-pembayaran.php", 'roles' => [3]],
    ];

    if (isset($publicPages[$page])) {
        include $publicPages[$page];
    } elseif (isset($protectedPages[$page])) {
        require_role($protectedPages[$page]['roles']);
        include $protectedPages[$page]['file'];
    } else {
        http_response_code(404);
        echo "tidak ada yang diakses";
    }
} elseif (isset($_GET['proses'])) {

    $proses = $_GET['proses'];

    switch ($proses) :
        default :
         echo "tidak ada yang diakses";
        break;

        case 'login' :
            include __DIR__ . "/../proses/proses_login.php";
        break;

        case 'verifikasi' :
            include __DIR__ . "/../proses/proses_login.php";
        break;

        case 'logout' :
            include __DIR__ . "/../proses/proses_logout.php";
        break;

    endswitch;
} else {
    $targetPage = isset($_SESSION['id_user'], $_SESSION['level'])
        ? get_dashboard_page((int) $_SESSION['level'])
        : 'login';
    header("Location: index.php?page=" . $targetPage);
    exit;
}