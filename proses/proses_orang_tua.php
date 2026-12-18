<?php
session_start();

require_once __DIR__ . '/../koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Metode request tidak diizinkan.');
}

$aksi = $_POST['aksi'] ?? '';
$nama = trim((string) ($_POST['nama'] ?? ''));
$noTelepon = trim((string) ($_POST['no_telepon'] ?? ''));
$noKk = trim((string) ($_POST['no_kk'] ?? ''));
$idOrangTua = filter_var($_POST['record_id'] ?? null, FILTER_VALIDATE_INT);
$pesan = null;

if ((int) ($_SESSION['level'] ?? 0) !== 1) {
    $pesan = ['jenis' => 'error', 'teks' => 'Hanya admin yang dapat mengubah data orang tua.'];
} elseif (
    empty($_SESSION['token']) ||
    !hash_equals($_SESSION['token'], (string) ($_POST['token'] ?? ''))
) {
    $pesan = ['jenis' => 'error', 'teks' => 'Sesi formulir tidak valid. Muat ulang halaman dan coba lagi.'];
} elseif (
    !in_array($aksi, ['tambah', 'edit'], true) ||
    preg_match_all('/./us', $nama, $karakterNama) === false ||
    count($karakterNama[0]) > 100 ||
    $nama === '' ||
    !preg_match('/\A[0-9+() -]{1,15}\z/', $noTelepon) ||
    !preg_match('/\A[0-9]{16}\z/', $noKk) ||
    ($aksi === 'edit' && (!$idOrangTua || $idOrangTua < 1))
) {
    $pesan = [
        'jenis' => 'error',
        'teks' => 'Periksa kembali nama, nomor telepon, dan nomor KK (harus 16 digit).',
    ];
} else {
    $transaksiDimulai = false;

    try {
        mysqli_begin_transaction($koneksi_database);
        $transaksiDimulai = true;

        if ($aksi === 'tambah') {
            $hasilLevel = mysqli_execute_query(
                $koneksi_database,
                'SELECT id_level FROM t_level WHERE nama_level = ?',
                ['Orang Tua']
            );
            $levelOrangTua = mysqli_fetch_assoc($hasilLevel);
            if (!$levelOrangTua) {
                throw new DomainException('Level Orang Tua belum tersedia di database.');
            }

            mysqli_execute_query(
                $koneksi_database,
                'INSERT INTO t_user (id_level, nama, no_telepon, status_aktif) VALUES (?, ?, ?, 1)',
                [$levelOrangTua['id_level'], $nama, $noTelepon]
            );
            $idUser = mysqli_insert_id($koneksi_database);
            mysqli_execute_query(
                $koneksi_database,
                'INSERT INTO t_orang_tua (id_user, no_kk) VALUES (?, ?)',
                [$idUser, $noKk]
            );
        } else {
            $orangTuaAda = mysqli_execute_query(
                $koneksi_database,
                'SELECT id_orang_tua FROM t_orang_tua WHERE id_orang_tua = ?',
                [$idOrangTua]
            );

            if (!mysqli_fetch_assoc($orangTuaAda)) {
                throw new DomainException('Data orang tua tidak ditemukan.');
            }

            mysqli_execute_query(
                $koneksi_database,
                'UPDATE t_orang_tua AS ot
                 INNER JOIN t_user AS u ON u.id_user = ot.id_user
                 SET u.nama = ?, u.no_telepon = ?, ot.no_kk = ?
                 WHERE ot.id_orang_tua = ?',
                [$nama, $noTelepon, $noKk, $idOrangTua]
            );
        }

        mysqli_commit($koneksi_database);
        $transaksiDimulai = false;
        $pesan = [
            'jenis' => 'sukses',
            'teks' => $aksi === 'tambah' ? 'Data orang tua berhasil ditambahkan.' : 'Data orang tua berhasil diperbarui.',
        ];
    } catch (DomainException $exception) {
        if ($transaksiDimulai) {
            mysqli_rollback($koneksi_database);
        }
        $pesan = ['jenis' => 'error', 'teks' => $exception->getMessage()];
    } catch (mysqli_sql_exception $exception) {
        if ($transaksiDimulai) {
            mysqli_rollback($koneksi_database);
        }
        error_log('Gagal menyimpan data orang tua: ' . $exception->getMessage());
        $pesan = [
            'jenis' => 'error',
            'teks' => (int) $exception->getCode() === 1062
                ? 'Nomor telepon atau nomor KK sudah terdaftar.'
                : 'Data orang tua gagal disimpan. Periksa koneksi database dan coba lagi.',
        ];
    }
}

$_SESSION['flash_data_orang_tua'] = $pesan;
$appBaseUrl = rtrim(
    str_replace('\\', '/', dirname(dirname($_SERVER['SCRIPT_NAME'] ?? '/routes/index.php'))),
    '/'
);
header('Location: ' . $appBaseUrl . '/routes/index.php?page=orang_tua');
exit;
