## PBL TRPL 107

CREATE DATABASE IF NOT EXISTS sppku
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE sppku;

-- ---------------------------------------------------------------------
-- 1. t_level : level hak akses
-- ---------------------------------------------------------------------
CREATE TABLE t_level (
  id_level    INT(11)     NOT NULL AUTO_INCREMENT,
  nama_level  VARCHAR(20) NOT NULL,
  PRIMARY KEY (id_level),
  UNIQUE KEY uq_level_nama (nama_level)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- 2. t_user : akun semua pengguna (login via nomor telepon + OTP)
-- ---------------------------------------------------------------------
CREATE TABLE t_user (
  id_user       INT(11)      NOT NULL AUTO_INCREMENT,
  id_level      INT(11)      NOT NULL,
  nama          VARCHAR(100) NOT NULL,
  no_telepon    VARCHAR(15)  NOT NULL,
  status_aktif  TINYINT(1)   NOT NULL DEFAULT 1,
  PRIMARY KEY (id_user),
  UNIQUE KEY uq_user_telepon (no_telepon),
  CONSTRAINT fk_user_level
    FOREIGN KEY (id_level) REFERENCES t_level (id_level)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- 3. t_orang_tua : wali murid (satu wali per nomor KK)
-- ---------------------------------------------------------------------
CREATE TABLE t_orang_tua (
  id_orang_tua  INT(11)     NOT NULL AUTO_INCREMENT,
  id_user       INT(11)     NOT NULL,
  no_kk         VARCHAR(16) NOT NULL,
  PRIMARY KEY (id_orang_tua),
  UNIQUE KEY uq_ortu_user (id_user),
  UNIQUE KEY uq_ortu_kk (no_kk),
  CONSTRAINT fk_ortu_user
    FOREIGN KEY (id_user) REFERENCES t_user (id_user)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- 4. t_otp : kode OTP (disimpan ter-hash)
-- ---------------------------------------------------------------------
CREATE TABLE t_otp (
  id_otp             INT(11)      NOT NULL AUTO_INCREMENT,
  id_user            INT(11)      NOT NULL,
  kode_otp           VARCHAR(255) NOT NULL,
  waktu_kirim        DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  waktu_kedaluwarsa  DATETIME     NOT NULL,
  status             VARCHAR(15)  NOT NULL DEFAULT 'Belum dipakai',
  PRIMARY KEY (id_otp),
  KEY idx_otp_user (id_user),
  CONSTRAINT fk_otp_user
    FOREIGN KEY (id_user) REFERENCES t_user (id_user)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT ck_otp_status
    CHECK (status IN ('Belum dipakai', 'Terpakai', 'Kedaluwarsa'))
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- 5. t_tarif_spp : tarif per tingkatan dan tahun ajaran
-- ---------------------------------------------------------------------
CREATE TABLE t_tarif_spp (
  id_tarif      INT(11)       NOT NULL AUTO_INCREMENT,
  tahun_ajaran  VARCHAR(9)    NOT NULL,
  tingkatan     VARCHAR(25)   NOT NULL,
  nominal       DECIMAL(12,2) NOT NULL,
  PRIMARY KEY (id_tarif),
  UNIQUE KEY uq_tarif (tahun_ajaran, tingkatan)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- 6. t_siswa : terhubung ke wali lewat no_kk
-- ---------------------------------------------------------------------
CREATE TABLE t_siswa (
  id_siswa   INT(11)      NOT NULL AUTO_INCREMENT,
  no_kk      VARCHAR(16)  NOT NULL,
  nama       VARCHAR(100) NOT NULL,
  kelas      VARCHAR(100) NOT NULL,
  tingkatan  VARCHAR(25)  NOT NULL,
  nis        VARCHAR(20)  NOT NULL,
  PRIMARY KEY (id_siswa),
  UNIQUE KEY uq_siswa_nis (nis),
  KEY idx_siswa_kk (no_kk),
  CONSTRAINT fk_siswa_kk
    FOREIGN KEY (no_kk) REFERENCES t_orang_tua (no_kk)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- 7. t_tagihan : satu tagihan per siswa per bulan
-- ---------------------------------------------------------------------
CREATE TABLE t_tagihan (
  id_tagihan   INT(11)       NOT NULL AUTO_INCREMENT,
  id_siswa     INT(11)       NOT NULL,
  id_tarif     INT(11)       NOT NULL,
  bulan        INT(2)        NOT NULL,
  tahun        INT(4)        NOT NULL,
  jatuh_tempo  DATE          NOT NULL,
  status       VARCHAR(20)   NOT NULL DEFAULT 'Belum dibayar',
  nominal      DECIMAL(12,2) NOT NULL,
  PRIMARY KEY (id_tagihan),
  UNIQUE KEY uq_tagihan_periode (id_siswa, bulan, tahun),
  KEY idx_tagihan_tarif (id_tarif),
  CONSTRAINT fk_tagihan_siswa
    FOREIGN KEY (id_siswa) REFERENCES t_siswa (id_siswa)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_tagihan_tarif
    FOREIGN KEY (id_tarif) REFERENCES t_tarif_spp (id_tarif)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT ck_tagihan_bulan CHECK (bulan BETWEEN 1 AND 12),
  CONSTRAINT ck_tagihan_status
    CHECK (status IN ('Belum dibayar', 'Menunggu verifikasi', 'Lunas'))
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- 8. t_laporan_pembayaran
--    Tidak ada UNIQUE pada id_tagihan: satu tagihan boleh punya
--    banyak laporan (laporan yang ditolak tetap tersimpan).
-- ---------------------------------------------------------------------
CREATE TABLE t_laporan_pembayaran (
  id_laporan     INT(11)       NOT NULL AUTO_INCREMENT,
  id_tagihan     INT(11)       NOT NULL,
  id_orang_tua   INT(11)       NOT NULL,
  tanggal_bayar  DATE          NOT NULL,
  bukti_transfer VARCHAR(255)  NOT NULL,
  status         VARCHAR(20)   NOT NULL DEFAULT 'Menunggu',
  waktu_lapor    DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  catatan        VARCHAR(255)  NULL,
  nominal        DECIMAL(12,2) NOT NULL,
  PRIMARY KEY (id_laporan),
  KEY idx_laporan_tagihan (id_tagihan),
  KEY idx_laporan_ortu (id_orang_tua),
  CONSTRAINT fk_laporan_tagihan
    FOREIGN KEY (id_tagihan) REFERENCES t_tagihan (id_tagihan)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_laporan_ortu
    FOREIGN KEY (id_orang_tua) REFERENCES t_orang_tua (id_orang_tua)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT ck_laporan_status
    CHECK (status IN ('Menunggu', 'Disetujui', 'Ditolak'))
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- 9. t_notifikasi
-- ---------------------------------------------------------------------
CREATE TABLE t_notifikasi (
  id_notifikasi  INT(11)      NOT NULL AUTO_INCREMENT,
  id_orang_tua   INT(11)      NOT NULL,
  id_laporan     INT(11)      NOT NULL,
  pesan          VARCHAR(255) NOT NULL,
  waktu_kirim    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id_notifikasi),
  KEY idx_notif_ortu (id_orang_tua),
  KEY idx_notif_laporan (id_laporan),
  CONSTRAINT fk_notif_ortu
    FOREIGN KEY (id_orang_tua) REFERENCES t_orang_tua (id_orang_tua)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_notif_laporan
    FOREIGN KEY (id_laporan) REFERENCES t_laporan_pembayaran (id_laporan)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

## Laporan pembayaran Orang Tua

Untuk database `sppku` yang sudah ada tetapi belum memiliki tabel laporan
pembayaran, jalankan `database/migrations/20261220_create_t_laporan_pembayaran.sql`
melalui menu **Import** di phpMyAdmin setelah memilih database `sppku`.
Migrasi memakai `CREATE TABLE IF NOT EXISTS`, sehingga aman dijalankan ulang.
Tabel ini menyimpan laporan dan status verifikasinya; halaman Orang Tua hanya
boleh mengirim bukti untuk tagihan miliknya yang berstatus **Belum dibayar**.

Bukti pembayaran menerima JPG, PNG, atau PDF dengan ukuran maksimal 5 MB.
File disimpan di `uploads/bukti-pembayaran` dengan nama acak dan dapat dilihat
pemilik laporan melalui halaman Riwayat Pembayaran.

Bendahara memproses laporan melalui menu **Laporan Pembayaran**. Persetujuan
menandai laporan **Disetujui** dan tagihan **Lunas**. Penolakan harus disertai
catatan, menandai laporan **Ditolak**, dan mengembalikan tagihan menjadi
**Belum dibayar** agar orang tua dapat mengirim ulang bukti.

## Pembuatan tagihan bulanan

`proses/generate_tagihan_bulanan.php` membuat tagihan untuk semua siswa pada
bulan berjalan. Skrip mencocokkan `t_siswa.tingkatan` dengan tarif pada
`t_tarif_spp` untuk tahun ajaran Juli-Juni, menetapkan jatuh tempo tanggal 10,
dan menyimpan nominal tarif ke tagihan. Jika ada tingkatan tanpa tarif untuk
tahun ajaran tersebut, proses dibatalkan dan menampilkan tingkatan yang perlu
dilengkapi.

Skrip aman dijalankan berulang kali: indeks unik `uq_tagihan_periode` mencegah
tagihan ganda untuk siswa dan bulan yang sama. Siswa yang baru ditambahkan
melalui halaman Data Siswa langsung dibuatkan tagihan bulan berjalan dalam
transaksi yang sama. Jika tarifnya belum tersedia, penambahan siswa juga
dibatalkan agar tidak ada data setengah jadi.

Untuk menjalankannya otomatis di Windows:

1. Buka **Task Scheduler** dan pilih **Create Basic Task**.
2. Atur trigger **Monthly**, hari ke-1, pada waktu setelah database MySQL XAMPP
   berjalan.
3. Pilih **Start a program**. Program: `C:\xampp\php\php.exe`.
4. Arguments: `C:\xampp\htdocs\SPPKU\proses\generate_tagihan_bulanan.php`.
   Sesuaikan lokasi jika folder XAMPP/proyek berbeda.
5. Di pengaturan task, aktifkan **Run task as soon as possible after a
   scheduled start is missed**.

Skrip hanya membuat tagihan bulan berjalan; ia tidak membuat tagihan susulan
untuk bulan-bulan yang terlewat. Pastikan tarif untuk tahun ajaran aktif sudah
tersedia untuk setiap tingkatan siswa sebelum task dijalankan.