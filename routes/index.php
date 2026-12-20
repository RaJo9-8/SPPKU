<?php

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once __DIR__ . "/../koneksi.php";

if (isset($_GET['page'])) {

    $page = $_GET['page'];

    switch ($page) :
        default :
         echo "tidak ada yang diakses";
        break;

        case 'login' :
            include __DIR__ . "/../halaman/login.php";
        break;

        case 'otp' :
            include __DIR__ . "/../halaman/otp.php";
        break;
        
        case 'dashboard' :
            if (empty($_SESSION['id_user'])) {
                header('Location: index.php?page=login');
                exit;
            }

            $level = (int) ($_SESSION['level'] ?? 0);
            if ($level === 1) {
                include __DIR__ . "/../halaman/admin/dashboard.php";
            } elseif ($level === 2) {
                include __DIR__ . "/../halaman/bendahara/dashboard-bendahara.php";
            } elseif ($level === 3) {
                include __DIR__ . "/../halaman/orang tua/dashboard-ortu.php";
            } else {
                http_response_code(403);
                exit('Level akun tidak memiliki dashboard.');
            }
        break;

        case 'dashboard_bendahara' :
            include __DIR__ . "/../halaman/bendahara/dashboard-bendahara.php";
        break;

        case 'laporan_pembayaran' :
            include __DIR__ . "/../halaman/bendahara/laporan-pembayaran.php";
        break;

        case 'dashboard_ortu' :
            include __DIR__ . "/../halaman/orang tua/dashboard-ortu.php";
        break;

        case 'riwayat_pembayaran' :
            include __DIR__ . "/../halaman/orang tua/riwayat-pembayaran.php";
        break;

        case 'upload_bukti_pembayaran' :
            include __DIR__ . "/../halaman/orang tua/upload-bukti-pembayaran.php";
        break;

        case 'bukti_pembayaran' :
            include __DIR__ . "/../proses/lihat_bukti_pembayaran.php";
        break;

        case 'siswa' :
            include __DIR__ . "/../halaman/admin/data-siswa.php";
        break;

        case 'tagihan' :
            include __DIR__ . "/../halaman/admin/data_tagihan.php";
        break;
        
        case 'orang_tua' :
            include __DIR__ . "/../halaman/admin/data-orang-tua.php";
        break;

        case 'user' :
            include __DIR__ . "/../halaman/admin/user.php";
        break;

        case 'tarif' :
            include __DIR__ . "/../halaman/admin/tarif-spp.php";
        break;


    endswitch;
}

if (isset($_GET['proses'])) {

    $page = $_GET['proses'];

    switch ($page) :
        default :
         echo "tidak ada yang diakses";
        break;

        case 'login' :
            include __DIR__ . "/../proses/proses_login.php";
        break;

        case 'otp' :
            include "otp/proses_login.php";
        break;

        case 'verifikasi' :
            include __DIR__ . "/../proses/proses_login.php";
        break;

        case 'logout' :
            include __DIR__ . "/../proses/proses_logout.php";
        break;

        case 'orang_tua' :
            include __DIR__ . "/../proses/proses_orang_tua.php";
        break;

        case 'user' :
            include __DIR__ . "/../proses/proses_user.php";
        break;

        case 'siswa' :
            include __DIR__ . "/../proses/proses_data_siswa.php";
        break;

        case 'tarif' :
            include __DIR__ . "/../proses/proses_tarif_spp.php";
        break;

        case 'laporan_pembayaran' :
            include __DIR__ . "/../proses/proses_laporan_pembayaran.php";
        break;

        case 'verifikasi_pembayaran' :
            include __DIR__ . "/../proses/proses_verifikasi_pembayaran.php";
        break;

    endswitch;
}