<?php
session_start();

if ((int) ($_SESSION['level'] ?? 0) !== 1) {
    http_response_code(403);
    exit('Akses admin diperlukan.');
}

require_once __DIR__ . '/../../koneksi.php';

$pesan = $_SESSION['flash_data_tarif'] ?? null;
unset($_SESSION['flash_data_tarif']);

$dataTarif = [];
$pesanError = null;

try {
    if (!$koneksi_database) {
        throw new RuntimeException('Koneksi database tidak tersedia.');
    }

    $hasil = mysqli_query(
        $koneksi_database,
        'SELECT id_tarif, tahun_ajaran, tingkatan, nominal
         FROM t_tarif_spp
         ORDER BY tahun_ajaran DESC, tingkatan'
    );

    if (!$hasil) {
        throw new RuntimeException(mysqli_error($koneksi_database));
    }

    while ($tarif = mysqli_fetch_assoc($hasil)) {
        $dataTarif[] = $tarif;
    }
} catch (mysqli_sql_exception | RuntimeException $exception) {
    error_log('Gagal memuat data tarif: ' . $exception->getMessage());
    $pesanError = 'Data tarif gagal dimuat. Silakan coba lagi nanti.';
}

require __DIR__ . '/../../layouts/header.php';
?>

<div class="app-layout">
    <?php require __DIR__ . '/../../layouts/sidebar.php'; ?>

    <div class="workspace">
        <?php require __DIR__ . '/../../layouts/navbar.php'; ?>

        <main class="page-content" id="main-content" aria-label="Konten Dashboard">
            <h1>Data Tarif SPP</h1>
            <p>Daftar tarif berdasarkan tahun ajaran dan tingkatan.</p>

            <?php if ($pesan !== null): ?>
              <p class="pesan-form <?= htmlspecialchars($pesan['jenis'], ENT_QUOTES, 'UTF-8') ?>" role="status">
                <?= htmlspecialchars($pesan['teks'], ENT_QUOTES, 'UTF-8') ?>
              </p>
            <?php endif; ?>

            <?php if ((int) ($_SESSION['level'] ?? 0) === 1): ?>
              <button type="button" class="tombol tombol-utama tombol-tambah" id="tombol-tambah">
                + Tambah Tarif
              </button>
            <?php endif; ?>

            <div class="tabel-wrap">
              <table class="tabel-data">
                <thead>
                  <tr>
                    <th>No</th>
                    <th>Tahun Ajaran</th>
                    <th>Tingkatan</th>
                    <th>Nominal</th>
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
                  <?php elseif (!$dataTarif): ?>
                    <tr>
                      <td colspan="<?= (int) ($_SESSION['level'] ?? 0) === 1 ? 5 : 4 ?>">
                        Belum ada data tarif.
                      </td>
                    </tr>
                  <?php else: ?>
                    <?php foreach ($dataTarif as $nomor => $tarif): ?>
                      <tr>
                        <td><?= $nomor + 1 ?></td>
                        <td><?= htmlspecialchars($tarif['tahun_ajaran'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($tarif['tingkatan'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td>Rp <?= number_format((float) $tarif['nominal'], 2, ',', '.') ?></td>
                        <?php if ((int) ($_SESSION['level'] ?? 0) === 1): ?>
                          <td>
                            <button
                              type="button"
                              class="tombol tombol-edit"
                              data-edit-record
                              data-record-id="<?= (int) $tarif['id_tarif'] ?>"
                              data-record-values="<?= htmlspecialchars(json_encode([
                                  'tahun_ajaran' => $tarif['tahun_ajaran'],
                                  'tingkatan' => $tarif['tingkatan'],
                                  'nominal' => $tarif['nominal'],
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
                <h2 id="judul-popup" data-add-title="Tambah Tarif SPP" data-edit-title="Edit Tarif SPP">Tambah Tarif SPP</h2>
                <form id="form-tarif" data-record-form action="<?= htmlspecialchars($appBaseUrl, ENT_QUOTES, 'UTF-8') ?>/routes/index.php?proses=tarif" method="post">
                  <input type="hidden" name="token" value="<?= htmlspecialchars($_SESSION['token'], ENT_QUOTES, 'UTF-8') ?>">
                  <input type="hidden" name="aksi" value="tambah">
                  <input type="hidden" name="record_id" data-record-id value="">
                  <label for="tahun-ajaran">Tahun Ajaran</label>
                  <input id="tahun-ajaran" type="text" name="tahun_ajaran" maxlength="9" placeholder="2025/2026" pattern="[0-9]{4}/[0-9]{4}" required>
                  <label for="tingkatan-tarif">Tingkatan</label>
                  <input id="tingkatan-tarif" type="text" name="tingkatan" maxlength="25" required>
                  <label for="nominal-tarif">Nominal (Rp)</label>
                  <input id="nominal-tarif" type="number" name="nominal" min="0" max="9999999999.99" step="0.01" required>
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
