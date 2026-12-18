<?php
session_start();

if ((int) ($_SESSION['level'] ?? 0) !== 1) {
    http_response_code(403);
    exit('Akses admin diperlukan.');
}

require_once __DIR__ . '/../../koneksi.php';

$zonaWaktu = new DateTimeZone('Asia/Jakarta');
$tanggalHariIni = new DateTimeImmutable('today', $zonaWaktu);
$tahunFilter = isset($_GET['tahun']) && is_string($_GET['tahun'])
    ? trim($_GET['tahun'])
    : $tanggalHariIni->format('Y');
$bulanFilter = isset($_GET['bulan']) && is_string($_GET['bulan'])
    ? trim($_GET['bulan'])
    : $tanggalHariIni->format('n');
$statusFilter = isset($_GET['status']) && is_string($_GET['status'])
    ? trim($_GET['status'])
    : '';
$daftarBulan = [
    1 => 'Januari',
    2 => 'Februari',
    3 => 'Maret',
    4 => 'April',
    5 => 'Mei',
    6 => 'Juni',
    7 => 'Juli',
    8 => 'Agustus',
    9 => 'September',
    10 => 'Oktober',
    11 => 'November',
    12 => 'Desember',
];
$daftarStatus = ['Belum dibayar', 'Menunggu verifikasi', 'Lunas'];
$pesanError = null;
$dataTagihan = [];
$daftarTahun = [(int) $tanggalHariIni->format('Y')];

if (
    ($tahunFilter !== '' && !preg_match('/\A[0-9]{4}\z/', $tahunFilter)) ||
    ($bulanFilter !== '' && (!ctype_digit($bulanFilter) || (int) $bulanFilter < 1 || (int) $bulanFilter > 12)) ||
    ($statusFilter !== '' && !in_array($statusFilter, $daftarStatus, true))
) {
    $pesanError = 'Filter yang dipilih tidak valid.';
}

try {
    if (!$koneksi_database) {
        throw new RuntimeException('Koneksi database tidak tersedia.');
    }

    $hasilTahun = mysqli_query($koneksi_database, 'SELECT DISTINCT tahun FROM t_tagihan ORDER BY tahun DESC');
    if (!$hasilTahun) {
        throw new RuntimeException(mysqli_error($koneksi_database));
    }
    while ($barisTahun = mysqli_fetch_assoc($hasilTahun)) {
        $daftarTahun[] = (int) $barisTahun['tahun'];
    }
    $daftarTahun = array_values(array_unique($daftarTahun));
    rsort($daftarTahun);

    if ($pesanError === null) {
        $kondisi = [];
        $parameter = [];
        if ($tahunFilter !== '') {
            $kondisi[] = 'tg.tahun = ?';
            $parameter[] = (int) $tahunFilter;
        }
        if ($bulanFilter !== '') {
            $kondisi[] = 'tg.bulan = ?';
            $parameter[] = (int) $bulanFilter;
        }
        if ($statusFilter !== '') {
            $kondisi[] = 'tg.status = ?';
            $parameter[] = $statusFilter;
        }

        $where = $kondisi ? 'WHERE ' . implode(' AND ', $kondisi) : '';
        $hasil = mysqli_execute_query(
            $koneksi_database,
            "SELECT tg.id_tagihan, tg.bulan, tg.tahun, tg.jatuh_tempo, tg.status, tg.nominal,
                    s.nama AS nama_siswa, s.nis, s.kelas, s.tingkatan,
                    u.nama AS nama_orang_tua
             FROM t_tagihan AS tg
             INNER JOIN t_siswa AS s ON s.id_siswa = tg.id_siswa
             INNER JOIN t_orang_tua AS ot ON ot.no_kk = s.no_kk
             INNER JOIN t_user AS u ON u.id_user = ot.id_user
             {$where}
             ORDER BY tg.tahun DESC, tg.bulan DESC, s.nama",
            $parameter
        );
        while ($tagihan = mysqli_fetch_assoc($hasil)) {
            $dataTagihan[] = $tagihan;
        }
    }
} catch (mysqli_sql_exception | RuntimeException $exception) {
    error_log('Gagal memuat daftar tagihan: ' . $exception->getMessage());
    $pesanError = 'Daftar tagihan gagal dimuat. Silakan coba lagi nanti.';
}

require __DIR__ . '/../../layouts/header.php';
?>

<div class="app-layout">
    <?php require __DIR__ . '/../../layouts/sidebar.php'; ?>

    <div class="workspace">
        <?php require __DIR__ . '/../../layouts/navbar.php'; ?>

        <main class="page-content" id="main-content" aria-label="Konten Tagihan">
            <h1>Data Tagihan SPP</h1>
            <p>Daftar tagihan yang sudah dibuat untuk siswa.</p>

            <form class="filter-tagihan" action="<?= htmlspecialchars($appBaseUrl, ENT_QUOTES, 'UTF-8') ?>/routes/index.php" method="get">
              <input type="hidden" name="page" value="tagihan">
              <label for="filter-tahun">Tahun
                <select id="filter-tahun" name="tahun">
                  <option value="">Semua tahun</option>
                  <?php foreach ($daftarTahun as $tahun): ?>
                    <option value="<?= $tahun ?>" <?= (string) $tahun === $tahunFilter ? 'selected' : '' ?>>
                      <?= $tahun ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </label>
              <label for="filter-bulan">Bulan
                <select id="filter-bulan" name="bulan">
                  <option value="">Semua bulan</option>
                  <?php foreach ($daftarBulan as $nomorBulan => $namaBulan): ?>
                    <option value="<?= $nomorBulan ?>" <?= (string) $nomorBulan === $bulanFilter ? 'selected' : '' ?>>
                      <?= htmlspecialchars($namaBulan, ENT_QUOTES, 'UTF-8') ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </label>
              <label for="filter-status">Status
                <select id="filter-status" name="status">
                  <option value="">Semua status</option>
                  <?php foreach ($daftarStatus as $status): ?>
                    <option value="<?= htmlspecialchars($status, ENT_QUOTES, 'UTF-8') ?>" <?= $status === $statusFilter ? 'selected' : '' ?>>
                      <?= htmlspecialchars($status, ENT_QUOTES, 'UTF-8') ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </label>
              <button type="submit" class="tombol tombol-utama">Terapkan</button>
            </form>

            <?php if ($pesanError !== null): ?>
              <p class="pesan-form error" role="alert">
                <?= htmlspecialchars($pesanError, ENT_QUOTES, 'UTF-8') ?>
              </p>
            <?php endif; ?>

            <div class="tabel-wrap">
              <table class="tabel-data tabel-tagihan">
                <thead>
                  <tr>
                    <th>No</th>
                    <th>Periode</th>
                    <th>Siswa</th>
                    <th>NIS</th>
                    <th>Kelas / Tingkatan</th>
                    <th>Orang Tua</th>
                    <th>Nominal</th>
                    <th>Jatuh Tempo</th>
                    <th>Status</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if ($pesanError !== null): ?>
                    <tr><td colspan="9">Data tidak dapat ditampilkan.</td></tr>
                  <?php elseif (!$dataTagihan): ?>
                    <tr><td colspan="9">Tidak ada tagihan untuk filter yang dipilih.</td></tr>
                  <?php else: ?>
                    <?php foreach ($dataTagihan as $nomor => $tagihan): ?>
                      <tr>
                        <td><?= $nomor + 1 ?></td>
                        <td><?= htmlspecialchars($daftarBulan[(int) $tagihan['bulan']] ?? (string) $tagihan['bulan'], ENT_QUOTES, 'UTF-8') ?> <?= (int) $tagihan['tahun'] ?></td>
                        <td><?= htmlspecialchars($tagihan['nama_siswa'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($tagihan['nis'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($tagihan['kelas'] . ' / ' . $tagihan['tingkatan'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($tagihan['nama_orang_tua'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td>Rp <?= number_format((float) $tagihan['nominal'], 2, ',', '.') ?></td>
                        <td><?= htmlspecialchars(date('d/m/Y', strtotime($tagihan['jatuh_tempo'])), ENT_QUOTES, 'UTF-8') ?></td>
                        <td><span class="status-tagihan status-<?= strtolower(str_replace(' ', '-', $tagihan['status'])) ?>"><?= htmlspecialchars($tagihan['status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                      </tr>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
        </main>
    </div>
</div>
<?php require __DIR__ . '/../../layouts/footer.php'; ?>
