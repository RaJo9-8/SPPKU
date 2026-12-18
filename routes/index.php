<?php

include __DIR__ . "/../koneksi.php";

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
            include __DIR__ . "/../halaman/admin/dashboard.php";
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

    endswitch;
}