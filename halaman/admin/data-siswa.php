<?php
session_start();

if ((int) ($_SESSION['level'] ?? 0) !== 1) {
    http_response_code(403);
    exit('Akses admin diperlukan.');
}

require_once __DIR__ . '/../../koneksi.php';

$pesan = $_SESSION['flash_data_siswa'] ?? null;
unset($_SESSION['flash_data_siswa']);

$dataSiswa = [];
$dataOrangTua = [];
$pesanError = null;

try {
    if (!$koneksi_database) {
        throw new RuntimeException('Koneksi database tidak tersedia.');
    }

    $hasilOrangTua = mysqli_query(
        $koneksi_database,
        "SELECT ot.no_kk, u.nama
         FROM t_orang_tua AS ot
         INNER JOIN t_user AS u ON u.id_user = ot.id_user
         ORDER BY u.nama"
    );
    if (!$hasilOrangTua) {
        throw new RuntimeException(mysqli_error($koneksi_database));
    }
    while ($orangTua = mysqli_fetch_assoc($hasilOrangTua)) {
        $dataOrangTua[] = $orangTua;
    }

    $hasilSiswa = mysqli_query(
        $koneksi_database,
        "SELECT s.id_siswa, s.nama, s.kelas, s.tingkatan, s.nis, s.no_kk, u.nama AS nama_orang_tua
         FROM t_siswa AS s
         INNER JOIN t_orang_tua AS ot ON ot.no_kk = s.no_kk
         INNER JOIN t_user AS u ON u.id_user = ot.id_user
         ORDER BY s.id_siswa"
    );
    if (!$hasilSiswa) {
        throw new RuntimeException(mysqli_error($koneksi_database));
    }
    while ($siswa = mysqli_fetch_assoc($hasilSiswa)) {
        $dataSiswa[] = $siswa;
    }
} catch (mysqli_sql_exception | RuntimeException $exception) {
    error_log('Gagal memuat data siswa: ' . $exception->getMessage());
    $pesanError = 'Data siswa gagal dimuat. Silakan coba lagi nanti.';
}

require __DIR__ . '/../../layouts/header.php';
?>

<div class="app-layout">
    <?php require __DIR__ . '/../../layouts/sidebar.php'; ?>

    <div class="workspace">
        <?php require __DIR__ . '/../../layouts/navbar.php'; ?>

        <main class="page-content" id="main-content" aria-label="Konten Dashboard">
            <h1>Data Siswa</h1>
            <p>Daftar siswa dan wali yang tersimpan di database.</p>

            <?php if ($pesan !== null): ?>
              <p class="pesan-form <?= htmlspecialchars($pesan['jenis'], ENT_QUOTES, 'UTF-8') ?>" role="status">
                <?= htmlspecialchars($pesan['teks'], ENT_QUOTES, 'UTF-8') ?>
              </p>
            <?php endif; ?>

            <?php if ((int) ($_SESSION['level'] ?? 0) === 1): ?>
              <button type="button" class="tombol tombol-utama tombol-tambah" id="tombol-tambah">
                + Tambah Siswa
              </button>
            <?php endif; ?>

            <div class="tabel-wrap">
              <table class="tabel-data tabel-siswa">
                <thead>
                  <tr>
                    <th>No</th>
                    <th>Nama Siswa</th>
                    <th>NIS</th>
                    <th>Kelas</th>
                    <th>Tingkatan</th>
                    <th>Orang Tua</th>
                    <th>Nomor KK</th>
                    <?php if ((int) ($_SESSION['level'] ?? 0) === 1): ?>
                      <th>Aksi</th>
                    <?php endif; ?>
                  </tr>
                </thead>
                <tbody>
                  <?php if ($pesanError !== null): ?>
                    <tr>
                      <td colspan="<?= (int) ($_SESSION['level'] ?? 0) === 1 ? 8 : 7 ?>">
                        <?= htmlspecialchars($pesanError, ENT_QUOTES, 'UTF-8') ?>
                      </td>
                    </tr>
                  <?php elseif (!$dataSiswa): ?>
                    <tr>
                      <td colspan="<?= (int) ($_SESSION['level'] ?? 0) === 1 ? 8 : 7 ?>">
                        Belum ada data siswa.
                      </td>
                    </tr>
                  <?php else: ?>
                    <?php foreach ($dataSiswa as $nomor => $siswa): ?>
                      <tr>
                        <td><?= $nomor + 1 ?></td>
                        <td><?= htmlspecialchars($siswa['nama'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($siswa['nis'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($siswa['kelas'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($siswa['tingkatan'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($siswa['nama_orang_tua'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($siswa['no_kk'], ENT_QUOTES, 'UTF-8') ?></td>
                        <?php if ((int) ($_SESSION['level'] ?? 0) === 1): ?>
                          <td>
                            <button
                              type="button"
                              class="tombol tombol-edit"
                              data-edit-record
                              data-record-id="<?= (int) $siswa['id_siswa'] ?>"
                              data-record-values="<?= htmlspecialchars(json_encode([
                                  'nama' => $siswa['nama'],
                                  'nis' => $siswa['nis'],
                                  'kelas' => $siswa['kelas'],
                                  'tingkatan' => $siswa['tingkatan'],
                                  'no_kk' => $siswa['no_kk'],
                              ], JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP), ENT_QUOTES, 'UTF-8') ?>"
                            >Edit</button>
                          </td>
                        <?php endif; ?>
                      </tr>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>

            <?php if ((int) ($_SESSION['level'] ?? 0) === 1): ?>
              <dialog id="popup-form" aria-labelledby="judul-popup">
                <h2 id="judul-popup" data-add-title="Tambah Siswa" data-edit-title="Edit Data Siswa">Tambah Siswa</h2>
                <form id="form-siswa" data-record-form action="<?= htmlspecialchars($appBaseUrl, ENT_QUOTES, 'UTF-8') ?>/routes/index.php?proses=siswa" method="post">
                  <input type="hidden" name="token" value="<?= htmlspecialchars($_SESSION['token'], ENT_QUOTES, 'UTF-8') ?>">
                  <input type="hidden" name="aksi" value="tambah">
                  <input type="hidden" name="record_id" data-record-id value="">
                  <label for="nama-siswa">Nama</label>
                  <input id="nama-siswa" type="text" name="nama" maxlength="100" required>
                  <label for="nis-siswa">NIS</label>
                  <input id="nis-siswa" type="text" name="nis" maxlength="20" required>
                  <label for="kelas-siswa">Kelas</label>
                  <input id="kelas-siswa" type="text" name="kelas" maxlength="100" required>
                  <label for="tingkatan-siswa">Tingkatan</label>
                  <input id="tingkatan-siswa" type="text" name="tingkatan" maxlength="25" required>
                  <label for="kk-siswa">Orang Tua / Nomor KK</label>
                  <select id="kk-siswa" name="no_kk" required>
                    <option value="">Pilih orang tua</option>
                    <?php foreach ($dataOrangTua as $orangTua): ?>
                      <option value="<?= htmlspecialchars($orangTua['no_kk'], ENT_QUOTES, 'UTF-8') ?>">
                        <?= htmlspecialchars($orangTua['nama'] . ' - ' . $orangTua['no_kk'], ENT_QUOTES, 'UTF-8') ?>
                      </option>
                    <?php endforeach; ?>
                  </select>
                  <div class="popup-aksi">
                    <button type="button" class="tombol tombol-batal" id="tombol-batal">Batal</button>
                    <button type="submit" class="tombol tombol-utama" id="tombol-simpan">Simpan</button>
                  </div>
                </form>
              </dialog>
            <?php endif; ?>
        </main>
    </div>
</div>
<?php require __DIR__ . '/../../layouts/footer.php'; ?>
