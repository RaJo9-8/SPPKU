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

        case 'orang_tua' :
            include __DIR__ . "/../halaman/admin/data-orang-tua.php";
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
            include __DIR__ . "/../proses/prose_login.php";
        break;

        case 'otp' :
            include "otp/proses_login.php";
        break;

        case 'verifikasi' :
            include __DIR__ . "/../proses/prose_login.php";
        break;

    endswitch;
}