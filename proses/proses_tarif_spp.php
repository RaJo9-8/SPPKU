<?php
session_start();

require_once __DIR__ . '/../koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Metode request tidak diizinkan.');
}

$aksi = $_POST['aksi'] ?? '';
$tahunAjaran = trim((string) ($_POST['tahun_ajaran'] ?? ''));
$tingkatan = trim((string) ($_POST['tingkatan'] ?? ''));
$nominal = trim((string) ($_POST['nominal'] ?? ''));
$recordId = filter_var($_POST['record_id'] ?? null, FILTER_VALIDATE_INT);
$pesan = null;
$tingkatanValid = preg_match_all('/./us', $tingkatan, $karakterTingkatan) !== false
    && count($karakterTingkatan[0]) <= 25
    && $tingkatan !== '';

if ((int) ($_SESSION['level'] ?? 0) !== 1) {
    $pesan = ['jenis' => 'error', 'teks' => 'Hanya admin yang dapat mengubah data tarif.'];
} elseif (
    empty($_SESSION['token']) ||
    !hash_equals($_SESSION['token'], (string) ($_POST['token'] ?? ''))
) {
    $pesan = ['jenis' => 'error', 'teks' => 'Sesi formulir tidak valid. Muat ulang halaman dan coba lagi.'];
} elseif (
    !in_array($aksi, ['tambah', 'edit'], true) ||
    !preg_match('/\A[0-9]{4}\/[0-9]{4}\z/', $tahunAjaran) ||
    !$tingkatanValid ||
    !preg_match('/\A[0-9]{1,10}(?:\.[0-9]{1,2})?\z/', $nominal) ||
    ($aksi === 'edit' && (!$recordId || $recordId < 1))
) {
    $pesan = [
        'jenis' => 'error',
        'teks' => 'Periksa kembali tahun ajaran, tingkatan, dan nominal tarif.',
    ];
} else {
    try {
        if ($aksi === 'tambah') {
            mysqli_execute_query(
                $koneksi_database,
                'INSERT INTO t_tarif_spp (tahun_ajaran, tingkatan, nominal) VALUES (?, ?, ?)',
                [$tahunAjaran, $tingkatan, $nominal]
            );
        } else {
            $tarifAda = mysqli_execute_query(
                $koneksi_database,
                'SELECT id_tarif FROM t_tarif_spp WHERE id_tarif = ?',
                [$recordId]
            );
            if (!mysqli_fetch_assoc($tarifAda)) {
                throw new DomainException('Data tarif tidak ditemukan.');
            }

            mysqli_execute_query(
                $koneksi_database,
                'UPDATE t_tarif_spp
                 SET tahun_ajaran = ?, tingkatan = ?, nominal = ?
                 WHERE id_tarif = ?',
                [$tahunAjaran, $tingkatan, $nominal, $recordId]
            );
        }

        $pesan = [
            'jenis' => 'sukses',
            'teks' => $aksi === 'tambah' ? 'Tarif berhasil ditambahkan.' : 'Tarif berhasil diperbarui.',
        ];
    } catch (DomainException $exception) {
        $pesan = ['jenis' => 'error', 'teks' => $exception->getMessage()];
    } catch (mysqli_sql_exception $exception) {
        error_log('Gagal menyimpan data tarif: ' . $exception->getMessage());
        $pesan = [
            'jenis' => 'error',
            'teks' => (int) $exception->getCode() === 1062
                ? 'Tarif untuk tahun ajaran dan tingkatan tersebut sudah ada.'
                : 'Tarif gagal disimpan. Periksa data dan koneksi database.',
        ];
    }
}

$_SESSION['flash_data_tarif'] = $pesan;
$appBaseUrl = rtrim(
    str_replace('\\', '/', dirname(dirname($_SERVER['SCRIPT_NAME'] ?? '/routes/index.php'))),
    '/'
);
header('Location: ' . $appBaseUrl . '/routes/index.php?page=tarif');
exit;
