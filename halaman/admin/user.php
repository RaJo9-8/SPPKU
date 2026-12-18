<?php
session_start();

if ((int) ($_SESSION['level'] ?? 0) !== 1) {
    http_response_code(403);
    exit('Akses admin diperlukan.');
}

require_once __DIR__ . '/../../koneksi.php';

$pesan = $_SESSION['flash_data_user'] ?? null;
unset($_SESSION['flash_data_user']);

$dataUser = [];
$dataLevel = [];
$pesanError = null;

try {
    if (!$koneksi_database) {
        throw new RuntimeException('Koneksi database tidak tersedia.');
    }

    $hasilLevel = mysqli_query($koneksi_database, 'SELECT id_level, nama_level FROM t_level ORDER BY id_level');
    if (!$hasilLevel) {
        throw new RuntimeException(mysqli_error($koneksi_database));
    }
    while ($level = mysqli_fetch_assoc($hasilLevel)) {
        $dataLevel[] = $level;
    }

    $hasilUser = mysqli_query(
        $koneksi_database,
        "SELECT u.id_user, u.nama, u.no_telepon, u.id_level, u.status_aktif, l.nama_level
         FROM t_user AS u
         INNER JOIN t_level AS l ON l.id_level = u.id_level
         ORDER BY u.id_user"
    );
    if (!$hasilUser) {
        throw new RuntimeException(mysqli_error($koneksi_database));
    }
    while ($user = mysqli_fetch_assoc($hasilUser)) {
        $dataUser[] = $user;
    }
} catch (mysqli_sql_exception | RuntimeException $exception) {
    error_log('Gagal memuat data user: ' . $exception->getMessage());
    $pesanError = 'Data user gagal dimuat. Silakan coba lagi nanti.';
}

require __DIR__ . '/../../layouts/header.php';
?>

<div class="app-layout">
    <?php require __DIR__ . '/../../layouts/sidebar.php'; ?>

    <div class="workspace">
        <?php require __DIR__ . '/../../layouts/navbar.php'; ?>

        <main class="page-content" id="main-content" aria-label="Konten Dashboard">
            <h1>Data User</h1>
            <p>Daftar akun pengguna yang tersimpan di database.</p>

            <?php if ($pesan !== null): ?>
              <p class="pesan-form <?= htmlspecialchars($pesan['jenis'], ENT_QUOTES, 'UTF-8') ?>" role="status">
                <?= htmlspecialchars($pesan['teks'], ENT_QUOTES, 'UTF-8') ?>
              </p>
            <?php endif; ?>

            <?php if ((int) ($_SESSION['level'] ?? 0) === 1): ?>
              <button type="button" class="tombol tombol-utama tombol-tambah" id="tombol-tambah">
                + Tambah User
              </button>
            <?php endif; ?>

            <div class="tabel-wrap">
              <table class="tabel-data">
                <thead>
                  <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Nomor Telepon</th>
                    <th>Level</th>
                    <th>Status</th>
                    <?php if ((int) ($_SESSION['level'] ?? 0) === 1): ?>
                      <th>Aksi</th>
                    <?php endif; ?>
                  </tr>
                </thead>
                <tbody>
                  <?php if ($pesanError !== null): ?>
                    <tr>
                      <td colspan="<?= (int) ($_SESSION['level'] ?? 0) === 1 ? 6 : 5 ?>">
                        <?= htmlspecialchars($pesanError, ENT_QUOTES, 'UTF-8') ?>
                      </td>
                    </tr>
                  <?php elseif (!$dataUser): ?>
                    <tr>
                      <td colspan="<?= (int) ($_SESSION['level'] ?? 0) === 1 ? 6 : 5 ?>">
                        Belum ada data user.
                      </td>
                    </tr>
                  <?php else: ?>
                    <?php foreach ($dataUser as $nomor => $user): ?>
                      <tr>
                        <td><?= $nomor + 1 ?></td>
                        <td><?= htmlspecialchars($user['nama'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($user['no_telepon'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($user['nama_level'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= (int) $user['status_aktif'] === 1 ? 'Aktif' : 'Nonaktif' ?></td>
                        <?php if ((int) ($_SESSION['level'] ?? 0) === 1): ?>
                          <td>
                            <button
                              type="button"
                              class="tombol tombol-edit"
                              data-edit-record
                              data-record-id="<?= (int) $user['id_user'] ?>"
                              data-record-values="<?= htmlspecialchars(json_encode([
                                  'nama' => $user['nama'],
                                  'no_telepon' => $user['no_telepon'],
                                  'id_level' => $user['id_level'],
                                  'status_aktif' => $user['status_aktif'],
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
                <h2 id="judul-popup" data-add-title="Tambah User" data-edit-title="Edit User">Tambah User</h2>
                <form id="form-user" data-record-form action="<?= htmlspecialchars($appBaseUrl, ENT_QUOTES, 'UTF-8') ?>/routes/index.php?proses=user" method="post">
                  <input type="hidden" name="token" value="<?= htmlspecialchars($_SESSION['token'], ENT_QUOTES, 'UTF-8') ?>">
                  <input type="hidden" name="aksi" value="tambah">
                  <input type="hidden" name="record_id" data-record-id value="">
                  <label for="nama-user">Nama</label>
                  <input id="nama-user" type="text" name="nama" maxlength="100" required>
                  <label for="telepon-user">Nomor Telepon</label>
                  <input id="telepon-user" type="tel" name="no_telepon" maxlength="15" pattern="[0-9+() -]{1,15}" required>
                  <label for="level-user">Level</label>
                  <select id="level-user" name="id_level" required>
                    <option value="">Pilih level</option>
                    <?php foreach ($dataLevel as $level): ?>
                      <option value="<?= (int) $level['id_level'] ?>">
                        <?= htmlspecialchars($level['nama_level'], ENT_QUOTES, 'UTF-8') ?>
                      </option>
                    <?php endforeach; ?>
                  </select>
                  <label for="status-user">Status</label>
                  <select id="status-user" name="status_aktif" required>
                    <option value="1">Aktif</option>
                    <option value="0">Nonaktif</option>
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