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
$idLevel = filter_var($_POST['id_level'] ?? null, FILTER_VALIDATE_INT);
$statusAktif = (string) ($_POST['status_aktif'] ?? '');
$recordId = filter_var($_POST['record_id'] ?? null, FILTER_VALIDATE_INT);
$pesan = null;
$namaValid = preg_match_all('/./us', $nama, $karakterNama) !== false
    && count($karakterNama[0]) <= 100
    && $nama !== '';

if ((int) ($_SESSION['level'] ?? 0) !== 1) {
    $pesan = ['jenis' => 'error', 'teks' => 'Hanya admin yang dapat mengubah data user.'];
} elseif (
    empty($_SESSION['token']) ||
    !hash_equals($_SESSION['token'], (string) ($_POST['token'] ?? ''))
) {
    $pesan = ['jenis' => 'error', 'teks' => 'Sesi formulir tidak valid. Muat ulang halaman dan coba lagi.'];
} elseif (
    !in_array($aksi, ['tambah', 'edit'], true) ||
    !$namaValid ||
    !preg_match('/\A[0-9+() -]{1,15}\z/', $noTelepon) ||
    !$idLevel ||
    !in_array($statusAktif, ['0', '1'], true) ||
    ($aksi === 'edit' && (!$recordId || $recordId < 1))
) {
    $pesan = [
        'jenis' => 'error',
        'teks' => 'Periksa kembali nama, nomor telepon, level, dan status user.',
    ];
} else {
    try {
        if ($aksi === 'tambah') {
            mysqli_execute_query(
                $koneksi_database,
                'INSERT INTO t_user (id_level, nama, no_telepon, status_aktif) VALUES (?, ?, ?, ?)',
                [$idLevel, $nama, $noTelepon, $statusAktif]
            );
        } else {
            $userAda = mysqli_execute_query(
                $koneksi_database,
                'SELECT id_user FROM t_user WHERE id_user = ?',
                [$recordId]
            );
            if (!mysqli_fetch_assoc($userAda)) {
                throw new DomainException('Data user tidak ditemukan.');
            }

            mysqli_execute_query(
                $koneksi_database,
                'UPDATE t_user
                 SET id_level = ?, nama = ?, no_telepon = ?, status_aktif = ?
                 WHERE id_user = ?',
                [$idLevel, $nama, $noTelepon, $statusAktif, $recordId]
            );
        }

        $pesan = [
            'jenis' => 'sukses',
            'teks' => $aksi === 'tambah' ? 'User berhasil ditambahkan.' : 'Data user berhasil diperbarui.',
        ];
    } catch (DomainException $exception) {
        $pesan = ['jenis' => 'error', 'teks' => $exception->getMessage()];
    } catch (mysqli_sql_exception $exception) {
        error_log('Gagal menyimpan data user: ' . $exception->getMessage());
        $pesan = [
            'jenis' => 'error',
            'teks' => (int) $exception->getCode() === 1062
                ? 'Nomor telepon tersebut sudah terdaftar.'
                : 'Data user gagal disimpan. Periksa data dan koneksi database.',
        ];
    }
}

$_SESSION['flash_data_user'] = $pesan;
$appBaseUrl = rtrim(
    str_replace('\\', '/', dirname(dirname($_SERVER['SCRIPT_NAME'] ?? '/routes/index.php'))),
    '/'
);
header('Location: ' . $appBaseUrl . '/routes/index.php?page=user');
exit;
