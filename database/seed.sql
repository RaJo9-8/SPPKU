-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 06, 2026 at 07:45 AM
-- Server version: 10.11.16-MariaDB
-- PHP Version: 8.3.36

SET FOREIGN_KEY_CHECKS=0;
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sppku`
--

--
-- Dumping data for table `keluarga`
--

INSERT INTO `keluarga` (`no_kk`) VALUES
('2171010101000001'),
('2171010101000002');

--
-- Dumping data for table `laporan_pembayaran`
--

INSERT INTO `laporan_pembayaran` (`id_laporan`, `id_tagihan`, `id_pelapor`, `tanggal_bayar`, `nominal`, `file_bukti`, `status`, `catatan`, `id_verifikator`, `tanggal_verifikasi`, `dibuat_pada`) VALUES
(1, 1, 1, '2026-07-10', 350000, 'bukti_7_andi.jpg', 'disetujui', 'Pembayaran sesuai nominal', 4, '2026-07-10 10:00:00', '2026-12-05 18:13:10'),
(2, 2, 2, '2026-07-12', 375000, 'bukti_7_nadia.png', 'menunggu', 'Menunggu pengecekan bukti bayar', NULL, NULL, '2026-12-05 18:13:10');

--
-- Dumping data for table `notifikasi`
--

INSERT INTO `notifikasi` (`id_notif`, `id_user`, `pesan`, `dibaca`, `dibuat_pada`) VALUES
(1, 1, 'Pembayaran SPP bulan Juli 2026 telah diterima.', 1, '2026-12-05 18:19:27'),
(2, 2, 'Silakan cek status verifikasi pembayaran SPP Anda.', 0, '2026-12-05 18:19:27');

--
-- Dumping data for table `orang_tua`
--

INSERT INTO `orang_tua` (`id_user`, `no_kk`, `hubungan`) VALUES
(1, '2171010101000001', 'ibu'),
(2, '2171010101000002', 'ayah');

--
-- Dumping data for table `otp_login`
--

INSERT INTO `otp_login` (`id_otp`, `id_user`, `kode_hash`, `kadaluarsa`, `terpakai`, `dibuat_pada`) VALUES
(1, 1, '482910', '2026-12-05 19:15:04', 0, '2026-12-05 18:16:50'),
(2, 2, '917405', '2026-12-05 19:15:04', 1, '2026-12-05 18:16:50');

--
-- Dumping data for table `siswa`
--

INSERT INTO `siswa` (`nis`, `nama`, `kelas`, `tingkat`, `no_kk`) VALUES
('20261001', 'Andi Saputra', 'X TKJ 1', 'X', '2171010101000001'),
('20261102', 'Nadia Putri', 'XI TKJ 2', 'XI', '2171010101000002');

--
-- Dumping data for table `tagihan_spp`
--

INSERT INTO `tagihan_spp` (`id_tagihan`, `nis`, `bulan`, `tahun_ajaran`, `nominal`, `jatuh_tempo`, `status`) VALUES
(1, '20261001', 7, '2026/2027', 350000, '2026-07-15', 'lunas'),
(2, '20261102', 7, '2026/2027', 375000, '2026-07-15', 'menunggu_verifikasi');

--
-- Dumping data for table `tarif_spp`
--

INSERT INTO `tarif_spp` (`id_tarif`, `tingkat`, `tahun_ajaran`, `nominal`) VALUES
(1, 'X', '2026/2027', 350000),
(2, 'XI', '2026/2027', 375000);

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id_user`, `nama`, `no_telepon`, `peran`, `status`, `email`, `foto`, `terakhir_masuk`, `dibuat_pada`) VALUES
(1, 'Rina Marlina', '081270001101', 'orang_tua', 'aktif', 'rina.ortu1@example.com', NULL, NULL, '2026-12-05 17:50:26'),
(2, 'Budi Santoso', '081270001102', 'orang_tua', 'aktif', 'budi.ortu2@example.com', NULL, NULL, '2026-12-05 17:50:26'),
(3, 'Dian Pratama', '081270001103', 'admin', 'aktif', 'admin.sppku@example.com', NULL, NULL, '2026-12-05 17:52:24'),
(4, 'Siti Rahmawati', '081270001104', 'bendahara', 'aktif', 'bendahara.sppku@example.com', NULL, NULL, '2026-12-05 17:52:24');
SET FOREIGN_KEY_CHECKS=1;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
