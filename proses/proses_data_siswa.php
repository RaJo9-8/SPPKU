<?php
session_start();

require_once __DIR__ . '/../koneksi.php';
require_once __DIR__ . '/fungsi_tagihan.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Metode request tidak diizinkan.');
}

$aksi = $_POST['aksi'] ?? '';
$nama = trim((string) ($_POST['nama'] ?? ''));
$nis = trim((string) ($_POST['nis'] ?? ''));
$kelas = trim((string) ($_POST['kelas'] ?? ''));
$tingkatan = trim((string) ($_POST['tingkatan'] ?? ''));
$noKk = trim((string) ($_POST['no_kk'] ?? ''));
$recordId = filter_var($_POST['record_id'] ?? null, FILTER_VALIDATE_INT);
$pesan = null;
$namaValid = preg_match_all('/./us', $nama, $karakterNama) !== false
    && count($karakterNama[0]) <= 100
    && $nama !== '';
$kelasValid = preg_match_all('/./us', $kelas, $karakterKelas) !== false
    && count($karakterKelas[0]) <= 100
    && $kelas !== '';
$tingkatanValid = preg_match_all('/./us', $tingkatan, $karakterTingkatan) !== false
    && count($karakterTingkatan[0]) <= 25
    && $tingkatan !== '';

if ((int) ($_SESSION['level'] ?? 0) !== 1) {
    $pesan = ['jenis' => 'error', 'teks' => 'Hanya admin yang dapat mengubah data siswa.'];
} elseif (
    empty($_SESSION['token']) ||
    !hash_equals($_SESSION['token'], (string) ($_POST['token'] ?? ''))
) {
    $pesan = ['jenis' => 'error', 'teks' => 'Sesi formulir tidak valid. Muat ulang halaman dan coba lagi.'];
} elseif (
    !in_array($aksi, ['tambah', 'edit'], true) ||
    !$namaValid ||
    $nis === '' ||
    strlen($nis) > 20 ||
    !$kelasValid ||
    !$tingkatanValid ||
    $noKk === '' ||
    ($aksi === 'edit' && (!$recordId || $recordId < 1))
) {
    $pesan = [
        'jenis' => 'error',
        'teks' => 'Periksa kembali nama, NIS, kelas, tingkatan, dan orang tua siswa.',
    ];
} else {
    $transaksiDimulai = false;

    try {
        mysqli_begin_transaction($koneksi_database);
        $transaksiDimulai = true;

        $orangTuaAda = mysqli_execute_query(
            $koneksi_database,
            'SELECT no_kk FROM t_orang_tua WHERE no_kk = ?',
            [$noKk]
        );
        if (!mysqli_fetch_assoc($orangTuaAda)) {
            throw new DomainException('Orang tua yang dipilih tidak ditemukan.');
        }

        if ($aksi === 'tambah') {
            mysqli_execute_query(
                $koneksi_database,
                'INSERT INTO t_siswa (no_kk, nama, kelas, tingkatan, nis) VALUES (?, ?, ?, ?, ?)',
                [$noKk, $nama, $kelas, $tingkatan, $nis]
            );
            $idSiswa = mysqli_insert_id($koneksi_database);
            buatTagihanBulanan(
                $koneksi_database,
                new DateTimeImmutable('today', new DateTimeZone('Asia/Jakarta')),
                $idSiswa
            );
        } else {
            $siswaAda = mysqli_execute_query(
                $koneksi_database,
                'SELECT id_siswa FROM t_siswa WHERE id_siswa = ?',
                [$recordId]
            );
            if (!mysqli_fetch_assoc($siswaAda)) {
                throw new DomainException('Data siswa tidak ditemukan.');
            }

            mysqli_execute_query(
                $koneksi_database,
                'UPDATE t_siswa
                 SET no_kk = ?, nama = ?, kelas = ?, tingkatan = ?, nis = ?
                 WHERE id_siswa = ?',
                [$noKk, $nama, $kelas, $tingkatan, $nis, $recordId]
            );
        }

        mysqli_commit($koneksi_database);
        $transaksiDimulai = false;
        $pesan = [
            'jenis' => 'sukses',
            'teks' => $aksi === 'tambah'
                ? 'Data siswa dan tagihan bulan berjalan berhasil dibuat.'
                : 'Data siswa berhasil diperbarui.',
        ];
    } catch (mysqli_sql_exception $exception) {
        if ($transaksiDimulai) {
            mysqli_rollback($koneksi_database);
        }
        error_log('Gagal menyimpan data siswa: ' . $exception->getMessage());
        $pesan = [
            'jenis' => 'error',
            'teks' => (int) $exception->getCode() === 1062
                ? 'NIS tersebut sudah terdaftar.'
                : 'Data siswa gagal disimpan. Periksa hubungan database dan coba lagi.',
        ];
    } catch (DomainException | RuntimeException $exception) {
        if ($transaksiDimulai) {
            mysqli_rollback($koneksi_database);
        }
        $pesan = ['jenis' => 'error', 'teks' => $exception->getMessage()];
    }
}

$_SESSION['flash_data_siswa'] = $pesan;
$appBaseUrl = rtrim(
    str_replace('\\', '/', dirname(dirname($_SERVER['SCRIPT_NAME'] ?? '/routes/index.php'))),
    '/'
);
header('Location: ' . $appBaseUrl . '/routes/index.php?page=siswa');
exit;
