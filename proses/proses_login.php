<?php
require_once __DIR__ . "/cek_akses.php";
include_once __DIR__ . "/../koneksi.php";

$aksi = $_POST['aksi'] ?? '';

if ($aksi == 'login') {

    $query = mysqli_execute_query($koneksi_database,
        "SELECT id_user FROM t_user WHERE no_telepon = ? AND status_aktif = 1",
        [$_POST['no_telepon']]);
    $user = mysqli_fetch_assoc($query);
    
    if (!$user) {
        exit("nomor tidak terdaftar");
    }

    $otp = (123456);
    // $otp = random_int(100000, 999999);

    mysqli_execute_query($koneksi_database,
        "INSERT INTO t_otp (id_user, kode_otp, waktu_kedaluwarsa)
         VALUES (?, ?, NOW() + INTERVAL 5 MINUTE)",
        [$user['id_user'], password_hash($otp, PASSWORD_DEFAULT)]);

    error_log("OTP: $otp");

    $_SESSION['pending'] = $user['id_user'];
    header("Location: index.php?page=otp");
    exit;
}

if ($aksi == 'verifikasi') {

    $query = mysqli_execute_query($koneksi_database,
        "SELECT u.id_user, u.id_level, u.nama, l.nama_level, o.id_otp, o.kode_otp
         FROM t_user u
         JOIN t_level l ON l.id_level = u.id_level
         JOIN t_otp o ON o.id_user = u.id_user
         WHERE u.id_user = ?
           AND o.status = 'Belum dipakai'
           AND o.waktu_kedaluwarsa > NOW()
         ORDER BY o.id_otp DESC LIMIT 1",
        [$_SESSION['pending'] ?? 0]);
    $data = mysqli_fetch_assoc($query);

    $otpInput = $_POST['otp'] ?? '';
    if (!$data || !password_verify($otpInput, $data['kode_otp'])) {
        exit("OTP salah atau kedaluwarsa");
    }

    mysqli_execute_query($koneksi_database,
        "UPDATE t_otp SET status = 'Terpakai' WHERE id_otp = ?",
        [$data['id_otp']]);

    session_regenerate_id(true);
    $_SESSION['id_user']    = $data['id_user'];
    $_SESSION['level']      = (int) $data['id_level'];
    $_SESSION['nama']       = $data['nama'];
    $_SESSION['nama_level'] = $data['nama_level'];
    unset($_SESSION['pending']);

    $dashboardPage = get_dashboard_page($_SESSION['level']);
    header("Location: index.php?page=" . $dashboardPage);
    exit;
}
