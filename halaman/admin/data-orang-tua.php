
<?php
session_start();

if ((int) ($_SESSION['level'] ?? 0) !== 1) {
    http_response_code(403);
    exit('Akses admin diperlukan.');
}

require_once __DIR__ . '/../../koneksi.php';

$pesan = $_SESSION['flash_data_orang_tua'] ?? null;
unset($_SESSION['flash_data_orang_tua']);

$dataOrangTua = [];
$pesanError = null;

try {
    if (!$koneksi_database) {
        throw new RuntimeException('Koneksi database tidak tersedia.');
    }

    $hasil = mysqli_query(
        $koneksi_database,
        "SELECT ot.id_orang_tua, u.nama, u.no_telepon, ot.no_kk
         FROM t_orang_tua AS ot
         INNER JOIN t_user AS u ON u.id_user = ot.id_user
         ORDER BY ot.id_orang_tua"
    );

    if (!$hasil) {
        throw new RuntimeException(mysqli_error($koneksi_database));
    }

    while ($orangTua = mysqli_fetch_assoc($hasil)) {
        $dataOrangTua[] = $orangTua;
    }
} catch (mysqli_sql_exception | RuntimeException $exception) {
    error_log('Gagal memuat data orang tua: ' . $exception->getMessage());
    $pesanError = 'Data orang tua gagal dimuat. Silakan coba lagi nanti.';
}

require __DIR__ . '/../../layouts/header.php';
?>

<div class="app-layout">
    <?php require __DIR__ . '/../../layouts/sidebar.php'; ?>

    <div class="workspace">
        <?php require __DIR__ . '/../../layouts/navbar.php'; ?>

        <main class="page-content" id="main-content" aria-label="Konten Dashboard">

            <h1>Data Orang Tua</h1>
            <p>Daftar orang tua yang terdaftar di database.</p>

          <?php if ($pesan !== null): ?>
            <p class="pesan-form <?= htmlspecialchars($pesan['jenis'], ENT_QUOTES, 'UTF-8') ?>" role="status">
              <?= htmlspecialchars($pesan['teks'], ENT_QUOTES, 'UTF-8') ?>
            </p>
          <?php endif; ?>

          <?php if ((int) ($_SESSION['level'] ?? 0) === 1): ?>
            <button type="button" class="tombol tombol-utama tombol-tambah" id="tombol-tambah">
              + Tambah Data
            </button>
          <?php endif; ?>

          <div class="tabel-wrap">
            <table class="tabel-data">
              <thead>
                <tr>
                  <th>No</th>
                  <th>Nama Orang Tua</th>
                  <th>Nomor Telepon</th>
                  <th>Nomor KK</th>
                  <?php if ((int) ($_SESSION['level'] ?? 0) === 1): ?>
                    <th>Aksi</th>
                  <?php endif; ?>
                </tr>
              </thead>
              <tbody>
                <?php if ($pesanError !== null): ?>
                  <tr>
                    <td colspan="<?= (int) ($_SESSION['level'] ?? 0) === 1 ? 5 : 4 ?>">
                      <?= htmlspecialchars($pesanError, ENT_QUOTES, 'UTF-8') ?>
                    </td>
                  </tr>
                <?php elseif (!$dataOrangTua): ?>
                  <tr>
                    <td colspan="<?= (int) ($_SESSION['level'] ?? 0) === 1 ? 5 : 4 ?>">
                      Belum ada data orang tua.
                    </td>
                  </tr>
                <?php else: ?>
                  <?php foreach ($dataOrangTua as $nomor => $orangTua): ?>
                    <tr>
                      <td><?= $nomor + 1 ?></td>
                      <td><?= htmlspecialchars($orangTua['nama'], ENT_QUOTES, 'UTF-8') ?></td>
                      <td><?= htmlspecialchars($orangTua['no_telepon'], ENT_QUOTES, 'UTF-8') ?></td>
                      <td><?= htmlspecialchars($orangTua['no_kk'], ENT_QUOTES, 'UTF-8') ?></td>
                      <?php if ((int) ($_SESSION['level'] ?? 0) === 1): ?>
                        <td>
                          <button
                            type="button"
                            class="tombol tombol-edit"
                            data-edit-record
                            data-record-id="<?= (int) $orangTua['id_orang_tua'] ?>"
                            data-record-values="<?= htmlspecialchars(json_encode([
                                'nama' => $orangTua['nama'],
                                'no_telepon' => $orangTua['no_telepon'],
                                'no_kk' => $orangTua['no_kk'],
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
              <h2 id="judul-popup" data-add-title="Tambah Data Orang Tua" data-edit-title="Edit Data Orang Tua">Tambah Data Orang Tua</h2>
              <form id="form-orang-tua" data-record-form action="<?= htmlspecialchars($appBaseUrl, ENT_QUOTES, 'UTF-8') ?>/routes/index.php?proses=orang_tua" method="post">
                <input type="hidden" name="token" value="<?= htmlspecialchars($_SESSION['token'], ENT_QUOTES, 'UTF-8') ?>">
                <input type="hidden" name="aksi" value="tambah">
                <input type="hidden" name="record_id" data-record-id value="">
                <label for="nama-orang-tua">Nama</label>
                <input id="nama-orang-tua" type="text" name="nama" maxlength="100" required>
                <label for="telepon-orang-tua">Nomor Telepon</label>
                <input id="telepon-orang-tua" type="tel" name="no_telepon" maxlength="15" pattern="[0-9+() -]{1,15}" required>
                <label for="kk-orang-tua">Nomor KK</label>
                <input id="kk-orang-tua" type="text" name="no_kk" inputmode="numeric" minlength="16" maxlength="16" pattern="[0-9]{16}" required>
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

