-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 08, 2026 at 09:15 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `inspeksi_bangunan`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `action` varchar(100) NOT NULL,
  `entity_type` varchar(100) DEFAULT NULL,
  `entity_id` bigint(20) UNSIGNED DEFAULT NULL,
  `description` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `user_id`, `action`, `entity_type`, `entity_id`, `description`, `ip_address`, `created_at`) VALUES
(1, 1, 'LOGIN', 'users', 1, 'Admin melakukan login ke sistem.', '127.0.0.1', '2026-10-30 22:27:51'),
(2, 1, 'CREATE', 'inspections', 1, 'Admin menjadwalkan inspeksi INS-20261015-A101 untuk Gedung Rektorat.', '127.0.0.1', '2026-10-30 22:27:51'),
(3, 2, 'UPDATE', 'inspections', 1, 'Petugas Dwi Gifa mengisi checklist inspeksi INS-20261015-A101.', '127.0.0.1', '2026-10-30 22:27:51'),
(4, 2, 'SUBMIT', 'inspections', 1, 'Petugas Dwi Gifa mengirimkan inspeksi INS-20261015-A101 untuk review.', '127.0.0.1', '2026-10-30 22:27:51'),
(5, 1, 'APPROVE', 'inspections', 1, 'Admin menyetujui laporan inspeksi INS-20261015-A101.', '127.0.0.1', '2026-10-30 22:27:51'),
(6, 3, 'SUBMIT', 'inspections', 2, 'Petugas Layra mengirimkan inspeksi INS-20261018-B202.', '127.0.0.1', '2026-10-30 22:27:51'),
(7, 1, 'APPROVE', 'inspections', 2, 'Admin menyetujui laporan inspeksi INS-20261018-B202.', '127.0.0.1', '2026-10-30 22:27:51'),
(8, 4, 'CREATE', 'inspection_findings', 4, 'Petugas Agung melaporkan temuan kritis retak struktural balok beton.', '127.0.0.1', '2026-10-30 22:27:51'),
(9, 4, 'LOGIN', 'users', 4, 'Pengguna Agung Rifandi (user) berhasil login.', '::1', '2026-10-30 22:48:15'),
(10, 2, 'LOGIN', 'users', 2, 'Pengguna Dwi Gifa Sefani Putri (user) berhasil login.', '::1', '2026-10-30 22:55:48'),
(11, 2, 'CREATE', 'inspection_findings', 7, 'Petugas Dwi Gifa Sefani Putri melaporkan temuan kerusakan: Dinding blok a', '::1', '2026-10-30 22:57:18'),
(12, 2, 'SUBMIT', 'inspections', 5, 'Petugas Dwi Gifa Sefani Putri mengirimkan laporan inspeksi untuk review (ID: 5).', '::1', '2026-10-30 22:57:35'),
(13, 1, 'LOGIN', 'users', 1, 'Pengguna Administrator (admin) berhasil login.', '::1', '2026-10-30 22:58:04'),
(14, 1, 'APPROVED', 'inspections', 5, 'Admin Administrator memutuskan status approved untuk inspeksi ID: 5', '::1', '2026-10-30 23:02:16'),
(15, 2, 'LOGIN', 'users', 2, 'Pengguna Dwi Gifa Sefani Putri (user) berhasil login.', '::1', '2026-10-30 23:51:00'),
(16, 1, 'LOGIN', 'users', 1, 'Pengguna Administrator (admin) berhasil login.', '::1', '2026-10-30 23:51:43'),
(17, 2, 'LOGIN', 'users', 2, 'Pengguna Dwi Gifa Sefani Putri (user) berhasil login.', '::1', '2026-10-30 23:52:27'),
(18, 4, 'LOGIN', 'users', 4, 'Pengguna Agung Rifandi (user) berhasil login.', '::1', '2026-10-30 23:52:43'),
(19, 4, 'CREATE', 'inspection_findings', 8, 'Petugas Agung Rifandi melaporkan temuan kerusakan: hbhbhb', '::1', '2026-10-30 23:53:16'),
(20, 4, 'CREATE', 'inspection_findings', 9, 'Petugas Agung Rifandi melaporkan temuan kerusakan: hh', '::1', '2026-10-30 23:53:34'),
(21, 1, 'LOGIN', 'users', 1, 'Pengguna Administrator (admin) berhasil login.', '::1', '2026-11-01 14:17:27'),
(22, 2, 'LOGIN', 'users', 2, 'Pengguna Dwi Gifa Sefani Putri (user) berhasil login.', '::1', '2026-11-01 14:22:38'),
(23, 2, 'LOGIN', 'users', 2, 'Pengguna Dwi Gifa Sefani Putri (user) berhasil login.', '::1', '2026-11-02 02:11:34'),
(24, 2, 'LOGIN', 'users', 2, 'Pengguna Dwi Gifa Sefani Putri (user) berhasil login.', '::1', '2026-11-02 02:11:48'),
(25, 2, 'LOGIN', 'users', 2, 'Pengguna Dwi Gifa Sefani Putri (user) berhasil login.', '::1', '2026-11-19 19:46:56'),
(26, 1, 'LOGIN', 'users', 1, 'Pengguna Administrator (admin) berhasil login.', '::1', '2026-11-19 19:55:40'),
(27, 2, 'LOGIN', 'users', 2, 'Pengguna Dwi Gifa Sefani Putri (user) berhasil login.', '::1', '2026-11-24 13:53:26'),
(28, 2, 'LOGIN', 'users', 2, 'Pengguna Dwi Gifa Sefani Putri (user) berhasil login.', '::1', '2026-11-24 14:15:23'),
(30, 1, 'LOGIN', 'users', 1, 'Pengguna Administrator (admin) berhasil login.', '::1', '2026-11-24 14:20:07'),
(31, 2, 'LOGIN', 'users', 2, 'Pengguna Dwi Gifa Sefani Putri (user) berhasil login.', '::1', '2026-11-24 14:33:03'),
(32, 2, 'LOGIN', 'users', 2, 'Pengguna Dwi Gifa Sefani Putri (user) berhasil login.', '::1', '2026-11-24 14:33:15'),
(33, 2, 'LOGIN', 'users', 2, 'Pengguna Dwi Gifa Sefani Putri (user) berhasil login.', '::1', '2026-11-24 15:16:27'),
(34, 1, 'LOGIN', 'users', 1, 'Pengguna Administrator (admin) berhasil login.', '::1', '2026-11-24 15:36:10'),
(35, 2, 'LOGIN', 'users', 2, 'Pengguna Dwi Gifa Sefani Putri (user) berhasil login.', '::1', '2026-11-24 16:15:31'),
(36, 2, 'LOGIN', 'users', 2, 'Pengguna Dwi Gifa Sefani Putri (user) berhasil login.', '::1', '2026-12-02 15:51:30'),
(37, 3, 'LOGIN', 'users', 3, 'Pengguna Layra Amarsha (user) berhasil login.', '::1', '2026-12-02 15:51:44'),
(38, 1, 'LOGIN', 'users', 1, 'Pengguna Administrator (admin) berhasil login.', '::1', '2026-12-02 15:52:44');

-- --------------------------------------------------------

--
-- Table structure for table `buildings`
--

CREATE TABLE `buildings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(30) NOT NULL,
  `name` varchar(150) NOT NULL,
  `building_type` varchar(100) NOT NULL,
  `address` text NOT NULL,
  `province` varchar(100) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `district` varchar(100) DEFAULT NULL,
  `village` varchar(100) DEFAULT NULL,
  `postal_code` varchar(10) DEFAULT NULL,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `floors` int(10) UNSIGNED DEFAULT NULL,
  `construction_year` year(4) DEFAULT NULL,
  `area_m2` decimal(12,2) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `buildings`
--

INSERT INTO `buildings` (`id`, `code`, `name`, `building_type`, `address`, `province`, `city`, `district`, `village`, `postal_code`, `latitude`, `longitude`, `floors`, `construction_year`, `area_m2`, `description`, `status`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 'GD-RKT01', 'Gedung Rektorat & Administrasi Pusat', 'Perkantoran', 'Jl. Tri Lomba Juang No. 1, Mugassari, Semarang Selatan', 'Jawa Tengah', 'Kota Semarang', 'Semarang Selatan', 'Mugassari', '50249', -6.9928000, 110.4215000, 5, '2018', 4500.00, 'Gedung perkantoran rektorat dan administrasi berlantai 5 dengan konstruksi beton bertulang modern.', 'active', 1, '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(2, 'GD-RSM02', 'RSUD Graha Medika Bangunan Paviliun A', 'Rumah Sakit', 'Jl. Pandanaran No. 45, Pekunden, Semarang Tengah', 'Jawa Tengah', 'Kota Semarang', 'Semarang Tengah', 'Pekunden', '50134', -6.9855000, 110.4150000, 4, '2015', 6200.50, 'Paviliun rawat inap dan poliklinik kelas 1 dengan standar keselamatan medis aktif.', 'active', 1, '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(3, 'GD-PER03', 'Perpustakaan Daerah & Arsip Kota', 'Fasilitas Umum', 'Jl. Pemuda No. 120, Sekayu, Semarang Tengah', 'Jawa Tengah', 'Kota Semarang', 'Semarang Tengah', 'Sekayu', '50132', -6.9782000, 110.4132000, 3, '2012', 3100.00, 'Pusat literasi publik dan arsip digital kota Semarang dengan ruang baca luas dan auditorium.', 'active', 1, '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(4, 'GD-SMK04', 'SMK Negeri 1 Rekayasa & Teknologi', 'Sekolah', 'Jl. Pahlawan No. 88, Pleburan, Semarang Selatan', 'Jawa Tengah', 'Kota Semarang', 'Semarang Selatan', 'Pleburan', '50241', -6.9945000, 110.4228000, 3, '2010', 5800.00, 'Gedung sekolah kejuruan bertingkat 3 yang mencakup 24 ruang kelas teori dan 6 laboratorium kejuruan.', 'active', 1, '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(5, 'GD-BAP05', 'Kantor Perencanaan Bappeda Wilayah I', 'Pemerintahan', 'Jl. Madukoro Raya No. 10, Krobokan, Semarang Barat', 'Jawa Tengah', 'Kota Semarang', 'Semarang Barat', 'Krobokan', '50141', -6.9691000, 110.3985000, 3, '2019', 2800.00, 'Kantor pelayanan dinas perencanaan pembangunan berstandar ramah disabilitas dan green building.', 'active', 1, '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(6, 'GD-GOR06', 'Gelanggang Olahraga & Pusat Komunitas Satria', 'Fasilitas Umum', 'Jl. Ki Mangunsarkoro No. 25, Karangkidul, Semarang Tengah', 'Jawa Tengah', 'Kota Semarang', 'Semarang Tengah', 'Karangkidul', '50241', -6.9890000, 110.4280000, 2, '2016', 7500.00, 'Arena olahraga indoor multifungsi dengan kapasitas 2.000 penonton dan sarana latihan atletik.', 'active', 1, '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(7, 'GD-MNR07', 'Menara Niaga Simpang Lima', 'Komersial', 'Jl. Ahmad Yani No. 15, Karangkidul, Semarang Tengah', 'Jawa Tengah', 'Kota Semarang', 'Semarang Tengah', 'Karangkidul', '50241', -6.9902000, 110.4255000, 8, '2021', 12000.00, 'Pusat pertokoan, perbankan dan co-working space berlantai 8 di kawasan segitiga emas komersial.', 'active', 1, '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(8, 'GD-ASR08', 'Asrama Mahasiswa Putri Asri', 'Hunian', 'Jl. Menoreh Tengah No. 4, Sampangan, Gajahmungkur', 'Jawa Tengah', 'Kota Semarang', 'Gajahmungkur', 'Sampangan', '50232', -7.0095000, 110.3950000, 4, '2017', 3400.00, 'Asrama hunian mahasiswa kapasitas 150 kamar dilengkapi dapur bersama dan sistem proteksi kebakaran.', 'active', 1, '2026-10-30 22:27:50', '2026-10-30 22:27:50');

-- --------------------------------------------------------

--
-- Table structure for table `checklist_items`
--

CREATE TABLE `checklist_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `item_name` varchar(180) NOT NULL,
  `description` text DEFAULT NULL,
  `requires_note` tinyint(1) NOT NULL DEFAULT 0,
  `requires_photo` tinyint(1) NOT NULL DEFAULT 0,
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `checklist_items`
--

INSERT INTO `checklist_items` (`id`, `category_id`, `item_name`, `description`, `requires_note`, `requires_photo`, `sort_order`, `is_active`, `created_at`) VALUES
(13, 1, 'Kondisi Kolom Beton', 'Periksa adanya retak struktural, beton keropos, atau tulangan baja terekspos.', 1, 1, 1, 1, '2026-10-30 22:27:50'),
(14, 1, 'Kondisi Balok Struktur', 'Periksa lendutan berlebih, keretakan geser, atau deformasi balok utama.', 1, 1, 2, 1, '2026-10-30 22:27:50'),
(15, 1, 'Struktur Pondasi & Sloof', 'Periksa penurunan tanah fondasi tidak merata atau keretakan sloof pengikat.', 1, 1, 3, 1, '2026-10-30 22:27:50'),
(16, 2, 'Retak pada Dinding Pasangan', 'Periksa retak diagonal, retak rambut, atau pemisahan plesteran dinding.', 1, 1, 1, 1, '2026-10-30 22:27:50'),
(17, 2, 'Kelembapan & Rembesan Dinding', 'Periksa pengelupasan cat, pertumbuhan lumut, atau rembesan pipa dinding.', 1, 1, 2, 1, '2026-10-30 22:27:50'),
(18, 2, 'Kondisi Kusen & Partisi', 'Periksa sambungan dinding dengan kusen dan stabilitas partisi gipsum.', 0, 1, 3, 1, '2026-10-30 22:27:50'),
(19, 3, 'Kondisi Penutup & Rangka Atap', 'Periksa genteng pecah/bergeser, karat rangka baja ringan atau lapuk kayu.', 1, 1, 1, 1, '2026-10-30 22:27:50'),
(20, 3, 'Talang & Saluran Pembuangan Air Hujan', 'Periksa sumbatan sampah, kemiringan talang, dan kebocoran sambungan talang.', 1, 1, 2, 1, '2026-10-30 22:27:50'),
(21, 3, 'Indikasi Kebocoran Atap', 'Periksa rembesan air pada dak beton atau plafon di bawah bidang atap.', 1, 1, 3, 1, '2026-10-30 22:27:50'),
(22, 4, 'Kerataan & Retak Permukaan Lantai', 'Periksa keramik meledak (popping), retak nat, atau penurunan plat lantai.', 1, 1, 1, 1, '2026-10-30 22:27:50'),
(23, 4, 'Lapisan Kedap Air / Waterproofing', 'Periksa efektivitas waterproofing terutama di area basah seperti toilet.', 1, 1, 2, 1, '2026-10-30 22:27:50'),
(24, 5, 'Kondisi Rangka & Panel Plafon', 'Periksa lendutan rangka hollow/kayu, kelembapan gipsum, dan sambungan drop ceiling.', 1, 1, 1, 1, '2026-10-30 22:27:50'),
(25, 5, 'Noda Air & Risiko Keruntuhan Plafon', 'Periksa tanda kebocoran air aktif yang membebani panel plafon.', 1, 1, 2, 1, '2026-10-30 22:27:50'),
(26, 6, 'Panel Distribusi Listrik (MDP/SDP)', 'Periksa kebersihan panel, penandaan MCB, grounding, dan kabel semrawut.', 1, 1, 1, 1, '2026-10-30 22:27:50'),
(27, 6, 'Kondisi Visual Stop Kontak & Saklar', 'Periksa tanda hangus/meleleh, penutup pecah, atau fiksasi longgar.', 1, 1, 2, 1, '2026-10-30 22:27:50'),
(28, 6, 'Instalasi Jalur Kabel & Tray', 'Periksa kabel tanpa konduit pelindung atau potensi gigitan hewan pengerat.', 0, 1, 3, 1, '2026-10-30 22:27:50'),
(29, 7, 'Fungsi Buka-Tutup & Engsel', 'Periksa kelancaran ayunan pintu, engsel macet, dan door closer otomatis.', 0, 1, 1, 1, '2026-10-30 22:27:50'),
(30, 7, 'Kaca & Pengunci (Kunci/Handle)', 'Periksa retak pada panel kaca serta kelayakan fungsi silinder kunci.', 1, 1, 2, 1, '2026-10-30 22:27:50'),
(31, 8, 'Saluran Air Bersih & Tekanan', 'Periksa kebocoran kran, sambungan pipa PVC/PPR, dan tekanan pompa transfer.', 1, 1, 1, 1, '2026-10-30 22:27:50'),
(32, 8, 'Saluran Pembuangan & Floor Drain', 'Periksa aliran air kotor, bau balik dari drainase, dan perangkap uap pipa.', 1, 1, 2, 1, '2026-10-30 22:27:50'),
(33, 9, 'Jalur Evakuasi & Rambu Darurat', 'Periksa kejelasan rambu EXIT menyala dan ketiadaan rintangan di koridor darurat.', 1, 1, 1, 1, '2026-10-30 22:27:50'),
(34, 9, 'Tabung APAR & Titik Hydrant', 'Periksa jarum tekanan APAR di zona hijau, segel utuh, dan akses valve hydrant.', 1, 1, 2, 1, '2026-10-30 22:27:50'),
(35, 9, 'Detektor Asap & Alarm Kebakaran', 'Periksa kebersihan smoke detector dan kesiapan indikator control panel alarm.', 0, 1, 3, 1, '2026-10-30 22:27:50');

-- --------------------------------------------------------

--
-- Table structure for table `finding_photos`
--

CREATE TABLE `finding_photos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `finding_id` bigint(20) UNSIGNED NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `original_name` varchar(255) DEFAULT NULL,
  `caption` varchar(255) DEFAULT NULL,
  `uploaded_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `finding_photos`
--

INSERT INTO `finding_photos` (`id`, `finding_id`, `file_path`, `original_name`, `caption`, `uploaded_by`, `created_at`) VALUES
(1, 1, 'sample_plafon_lembab.svg', 'foto_plafon_koridor3.svg', 'Foto rembesan air pada gipsum koridor lantai 3', 2, '2026-10-30 22:27:51'),
(2, 2, 'sample_stopkontak.svg', 'foto_stopkontak_arsip.svg', 'Tutup stop kontak pecah terbuka di ruang arsip', 2, '2026-10-30 22:27:51'),
(3, 3, 'sample_dinding_rembes.svg', 'foto_dinding_kamar204.svg', 'Cat mengelupas berjamur dinding kamar 204', 3, '2026-10-30 22:27:51'),
(4, 4, 'sample_retak_balok.svg', 'foto_retak_balok_mesin.svg', 'Retak diagonal 1.8mm pada tumpuan balok lab mesin', 4, '2026-10-30 22:27:51'),
(5, 5, 'sample_kabel_daya.svg', 'foto_kabel_tanpa_konduit.svg', 'Kabel NYY melintang tanpa pelindung di selasar bengkel', 4, '2026-10-30 22:27:51'),
(6, 6, 'sample_korosi_baja.svg', 'foto_korosi_baja_tribun.svg', 'Plat buhul kuda-kuda rangka atap berkarat', 5, '2026-10-30 22:27:51'),
(7, 7, 'finding_7_1793401038_0.png', 'g30 (3).png', 'Dinding blok a', 2, '2026-10-30 22:57:18'),
(8, 8, 'finding_8_1793404396_0.png', 'g30 (3).png', 'hbhbhb', 4, '2026-10-30 23:53:16');

-- --------------------------------------------------------

--
-- Table structure for table `follow_ups`
--

CREATE TABLE `follow_ups` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `finding_id` bigint(20) UNSIGNED NOT NULL,
  `created_by` bigint(20) UNSIGNED NOT NULL,
  `status` enum('open','in_progress','completed','not_actionable') NOT NULL,
  `notes` text NOT NULL,
  `target_date` date DEFAULT NULL,
  `completed_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `follow_ups`
--

INSERT INTO `follow_ups` (`id`, `finding_id`, `created_by`, `status`, `notes`, `target_date`, `completed_at`, `created_at`) VALUES
(1, 1, 1, 'in_progress', 'Tim pemeliharaan kampus telah melakukan pengecekan atap dak dan membeli bahan pelapis bitumen anti bocor.', '2026-10-20', NULL, '2026-10-30 22:27:51'),
(2, 1, 1, 'completed', 'Pekerjaan perbaikan talang dak selesai 100%, penggantian plafon gipsum telah rapi dan dicat.', '2026-10-22', '2026-10-22 14:00:00', '2026-10-30 22:27:51'),
(3, 2, 1, 'completed', 'Penggantian stop kontak baru Schneider Electric dengan pengaman anak selesai dipasang.', '2026-10-18', '2026-10-18 16:30:00', '2026-10-30 22:27:51'),
(4, 3, 1, 'in_progress', 'Surat tugas pemanggilan teknisi plumbing sudah diterbitkan oleh pihak RSUD. Pembongkaran keramik dijadwalkan besok lusa.', '2026-11-04', NULL, '2026-10-30 22:27:51'),
(5, 4, 1, 'open', 'Temuan baru diteruskan ke dinas PU untuk pengadaan uji teknis kelayakan struktur beton.', '2026-11-10', NULL, '2026-10-30 22:27:51');

-- --------------------------------------------------------

--
-- Table structure for table `inspections`
--

CREATE TABLE `inspections` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `inspection_number` varchar(40) NOT NULL,
  `building_id` bigint(20) UNSIGNED NOT NULL,
  `assigned_user_id` bigint(20) UNSIGNED NOT NULL,
  `created_by` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(180) NOT NULL,
  `inspection_type` varchar(100) DEFAULT NULL,
  `scheduled_date` date NOT NULL,
  `started_at` datetime DEFAULT NULL,
  `submitted_at` datetime DEFAULT NULL,
  `approved_at` datetime DEFAULT NULL,
  `status` enum('scheduled','in_progress','pending_review','revision','approved','cancelled') NOT NULL DEFAULT 'scheduled',
  `general_notes` text DEFAULT NULL,
  `review_notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `inspections`
--

INSERT INTO `inspections` (`id`, `inspection_number`, `building_id`, `assigned_user_id`, `created_by`, `title`, `inspection_type`, `scheduled_date`, `started_at`, `submitted_at`, `approved_at`, `status`, `general_notes`, `review_notes`, `created_at`, `updated_at`) VALUES
(1, 'INS-20261015-A101', 1, 2, 1, 'Inspeksi Triwulan Rutin Semester II', 'Rutin', '2026-10-15', '2026-10-15 09:00:00', '2026-10-15 14:30:00', '2026-10-16 10:00:00', 'approved', 'Secara umum kondisi struktur bangunan Gedung Rektorat terpelihara sangat baik. Ditemukan beberapa catatan minor pada plafon lantai 3 dan kabel panel listrik.', 'Laporan lengkap dan terdokumentasi dengan baik. Rekomendasi perbaikan plafon disetujui untuk dianggarkan pada pemeliharaan rutin bulan depan.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(2, 'INS-20261018-B202', 2, 3, 1, 'Pemeriksaan Keselamatan & Proteksi Ruang Rawat', 'Audit Keselamatan', '2026-10-18', '2026-10-18 08:30:00', '2026-10-18 15:45:00', '2026-10-19 11:20:00', 'approved', 'Fasilitas keselamatan ruangan rawat inap berfungsi normal. APAR bertekanan baik. Perlu perhatian pada rembesan dinding toilet ruang rawat 204.', 'Disetujui. Tindak lanjut perbaikan plumbing pada toilet lantai 2 agar diprioritaskan oleh tim teknis medis.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(3, 'INS-20261025-C303', 4, 4, 1, 'Inspeksi Berkala Fasilitas Workshop & Lab', 'Berkala', '2026-10-25', '2026-10-25 10:00:00', '2026-10-25 16:00:00', NULL, 'pending_review', 'Ditemukan retak struktural pada balok sayap timur laboratorium mesin, serta beberapa kabel instalasi panel daya utama tanpa pengaman pipa konduit.', NULL, '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(4, 'INS-20261027-D404', 6, 5, 1, 'Pemeriksaan Kelayakan Struktur Atap & Fasilitas Umum', 'Kelaikan Fungsi', '2026-10-27', '2026-10-27 09:15:00', '2026-10-27 13:00:00', NULL, 'revision', 'Rangka atap tribun barat menunjukkan korosi ringan akibat kebocoran talang air. Pintu darurat sisi selatan sedikit seret saat dibuka.', 'Mohon lampirkan foto close-up detail karat pada sambungan baut rangka atap dan hasil uji bukaan pintu evakuasi.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(5, 'INS-20261029-E505', 7, 2, 1, 'Inspeksi Kesiapan Sistem Proteksi Gedung Tinggi', 'Audit Kelaikan', '2026-10-29', '2026-10-29 10:30:00', '2026-10-31 05:57:35', '2026-10-31 06:02:16', 'approved', 'Sedang melakukan pengecekan sensor detektor asap dan hidran kebakaran pada lantai 5 hingga 8.', '', '2026-10-30 22:27:50', '2026-10-30 23:02:16'),
(6, 'INS-20261102-F606', 5, 3, 1, 'Inspeksi Semesteran Gedung Pemerintahan', 'Rutin', '2026-11-02', NULL, NULL, NULL, 'scheduled', 'Jadwal inspeksi komprehensif struktur, MEP, dan aksesibilitas ramah disabilitas.', NULL, '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(7, 'INS-20261105-G707', 8, 4, 1, 'Pemeriksaan Rutin Pra-Semester Genap', 'Rutin', '2026-11-05', NULL, NULL, NULL, 'scheduled', 'Pemeriksaan utilitas kamar, saluran air bersih, dan kesiapan jalur evakuasi kebakaran.', NULL, '2026-10-30 22:27:50', '2026-10-30 22:27:50');

-- --------------------------------------------------------

--
-- Table structure for table `inspection_categories`
--

CREATE TABLE `inspection_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `inspection_categories`
--

INSERT INTO `inspection_categories` (`id`, `name`, `description`, `sort_order`, `is_active`, `created_at`) VALUES
(1, 'Struktur', 'Pemeriksaan visual elemen struktur yang dapat diakses.', 1, 1, '2026-10-21 12:57:21'),
(2, 'Dinding', 'Pemeriksaan kondisi dinding dan permukaan.', 2, 1, '2026-10-21 12:57:21'),
(3, 'Atap', 'Pemeriksaan visual penutup atap dan indikasi kebocoran.', 3, 1, '2026-10-21 12:57:21'),
(4, 'Lantai', 'Pemeriksaan kondisi permukaan lantai.', 4, 1, '2026-10-21 12:57:21'),
(5, 'Plafon', 'Pemeriksaan kondisi plafon dan indikasi rembesan.', 5, 1, '2026-10-21 12:57:21'),
(6, 'Instalasi Listrik', 'Pemeriksaan visual instalasi listrik secara aman.', 6, 1, '2026-10-21 12:57:21'),
(7, 'Pintu dan Jendela', 'Pemeriksaan fungsi dan kondisi bukaan.', 7, 1, '2026-10-21 12:57:21'),
(8, 'Sanitasi', 'Pemeriksaan visual perlengkapan dan saluran sanitasi.', 8, 1, '2026-10-21 12:57:21'),
(9, 'Keselamatan', 'Pemeriksaan akses keluar dan perlengkapan keselamatan.', 9, 1, '2026-10-21 12:57:21'),
(10, 'yuu', 'yyy', 3, 0, '2026-11-24 16:02:38');

-- --------------------------------------------------------

--
-- Table structure for table `inspection_details`
--

CREATE TABLE `inspection_details` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `inspection_id` bigint(20) UNSIGNED NOT NULL,
  `checklist_item_id` bigint(20) UNSIGNED NOT NULL,
  `condition_status` enum('good','attention','damaged','not_checked') NOT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `inspection_details`
--

INSERT INTO `inspection_details` (`id`, `inspection_id`, `checklist_item_id`, `condition_status`, `notes`, `created_at`, `updated_at`) VALUES
(1, 1, 13, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(2, 1, 14, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(3, 1, 15, 'attention', 'Perlu perhatian dan monitoring rutin.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(4, 1, 16, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(5, 1, 17, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(6, 1, 18, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(7, 1, 19, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(8, 1, 20, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(9, 1, 21, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(10, 1, 22, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(11, 1, 23, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(12, 1, 24, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(13, 1, 25, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(14, 1, 26, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(15, 1, 27, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(16, 1, 28, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(17, 1, 29, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(18, 1, 30, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(19, 1, 31, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(20, 1, 32, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(21, 1, 33, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(22, 1, 34, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(23, 1, 35, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(24, 2, 13, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(25, 2, 14, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(26, 2, 15, 'damaged', 'Terlihat kerusakan yang memerlukan perbaikan / penanganan teknis.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(27, 2, 16, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(28, 2, 17, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(29, 2, 18, 'attention', 'Perlu perhatian dan monitoring rutin.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(30, 2, 19, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(31, 2, 20, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(32, 2, 21, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(33, 2, 22, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(34, 2, 23, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(35, 2, 24, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(36, 2, 25, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(37, 2, 26, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(38, 2, 27, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(39, 2, 28, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(40, 2, 29, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(41, 2, 30, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(42, 2, 31, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(43, 2, 32, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(44, 2, 33, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(45, 2, 34, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(46, 2, 35, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(47, 3, 13, 'damaged', 'Terlihat kerusakan yang memerlukan perbaikan / penanganan teknis.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(48, 3, 14, 'damaged', 'Terlihat kerusakan yang memerlukan perbaikan / penanganan teknis.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(49, 3, 15, 'attention', 'Perlu perhatian dan monitoring rutin.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(50, 3, 16, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(51, 3, 17, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(52, 3, 18, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(53, 3, 19, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(54, 3, 20, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(55, 3, 21, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(56, 3, 22, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(57, 3, 23, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(58, 3, 24, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(59, 3, 25, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(60, 3, 26, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(61, 3, 27, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(62, 3, 28, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(63, 3, 29, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(64, 3, 30, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(65, 3, 31, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(66, 3, 32, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(67, 3, 33, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(68, 3, 34, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(69, 3, 35, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(70, 4, 13, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(71, 4, 14, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(72, 4, 15, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(73, 4, 16, 'attention', 'Perlu perhatian dan monitoring rutin.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(74, 4, 17, 'damaged', 'Terlihat kerusakan yang memerlukan perbaikan / penanganan teknis.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(75, 4, 18, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(76, 4, 19, 'damaged', 'Terlihat kerusakan yang memerlukan perbaikan / penanganan teknis.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(77, 4, 20, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(78, 4, 21, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(79, 4, 22, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(80, 4, 23, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(81, 4, 24, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(82, 4, 25, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(83, 4, 26, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(84, 4, 27, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(85, 4, 28, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(86, 4, 29, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(87, 4, 30, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(88, 4, 31, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(89, 4, 32, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(90, 4, 33, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(91, 4, 34, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(92, 4, 35, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(93, 5, 13, 'not_checked', '', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(94, 5, 14, 'not_checked', '', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(95, 5, 15, 'not_checked', '', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(96, 5, 16, 'not_checked', '', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(97, 5, 17, 'not_checked', '', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(98, 5, 18, 'not_checked', '', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(99, 5, 19, 'not_checked', '', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(100, 5, 20, 'not_checked', '', '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(101, 5, 21, 'not_checked', '', '2026-10-30 22:27:51', '2026-10-30 22:27:51'),
(102, 5, 22, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:51', '2026-10-30 22:27:51'),
(103, 5, 23, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:51', '2026-10-30 22:27:51'),
(104, 5, 24, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:51', '2026-10-30 22:27:51'),
(105, 5, 25, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:51', '2026-10-30 22:27:51'),
(106, 5, 26, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:51', '2026-10-30 22:27:51'),
(107, 5, 27, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:51', '2026-10-30 22:27:51'),
(108, 5, 28, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:51', '2026-10-30 22:27:51'),
(109, 5, 29, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:51', '2026-10-30 22:27:51'),
(110, 5, 30, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:51', '2026-10-30 22:27:51'),
(111, 5, 31, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:51', '2026-10-30 22:27:51'),
(112, 5, 32, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:51', '2026-10-30 22:27:51'),
(113, 5, 33, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:51', '2026-10-30 22:27:51'),
(114, 5, 34, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:51', '2026-10-30 22:27:51'),
(115, 5, 35, 'good', 'Kondisi baik dan berfungsi normal.', '2026-10-30 22:27:51', '2026-10-30 22:27:51');

-- --------------------------------------------------------

--
-- Table structure for table `inspection_findings`
--

CREATE TABLE `inspection_findings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `inspection_id` bigint(20) UNSIGNED NOT NULL,
  `detail_id` bigint(20) UNSIGNED DEFAULT NULL,
  `title` varchar(180) NOT NULL,
  `location_description` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `priority` enum('low','medium','high','critical') NOT NULL DEFAULT 'medium',
  `recommendation` text DEFAULT NULL,
  `follow_up_status` enum('open','in_progress','completed','not_actionable') NOT NULL DEFAULT 'open',
  `resolution_notes` text DEFAULT NULL,
  `resolved_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `inspection_findings`
--

INSERT INTO `inspection_findings` (`id`, `inspection_id`, `detail_id`, `title`, `location_description`, `description`, `priority`, `recommendation`, `follow_up_status`, `resolution_notes`, `resolved_at`, `created_at`, `updated_at`) VALUES
(1, 1, NULL, 'Noda Air dan Plafon Melendut di Koridor Sayap Barat Lantai 3', 'Gedung Rektorat Lantai 3 Koridor Barat depan Ruang Rapat 302', 'Terdapat bekas rembesan air seluas kurang lebih 1.5 x 1 meter pada panel plafon gipsum, rangka plafon tampak sedikit melendut akibat beban air bocor dari talang dak atas saat hujan deras.', 'medium', 'Segera periksa dan tambal kebocoran sambungan talang dak atap beton, lalu ganti 2 lembar panel gipsum yang melendut.', 'completed', 'Kebocoran talang dak telah ditambal dengan pelapis bitumen sika, dan plafon gipsum telah diganti baru serta dicat ulang.', '2026-10-22 14:00:00', '2026-10-30 22:27:51', '2026-10-30 22:27:51'),
(2, 1, NULL, 'Penutup Stop Kontak Pecah di Ruang Arsip Lantai 1', 'Lantai 1, Ruang Tata Usaha & Kearsipan Sudut Selatan', 'Penutup mika stop kontak 2 lubang pecah sehingga bagian terminal kabel bermuatan fasa terbuka, membahayakan keselamatan staf arsip.', 'high', 'Segera ganti stop kontak dengan tipe bertutup pengaman (child-protection) dan pastikan kabel grounding terpasang rapat.', 'completed', 'Stop kontak telah diganti baru oleh teknisi listrik kampus pada 18 Oktober 2026.', '2026-10-18 16:30:00', '2026-10-30 22:27:51', '2026-10-30 22:27:51'),
(3, 2, NULL, 'Rembesan Air dan Cat Terkelupas pada Dinding Toilet Pasien Kamar 204', 'Paviliun A Lantai 2, Kamar Rawat Inap No. 204 Toilet Dalam', 'Dinding luar toilet kamar 204 mengalami rembesan air konstan dari pipa instalasi air kotor di balik dinding, menyebabkan cat berjamur dan terkelupas sepanjang 1.2 meter.', 'medium', 'Lakukan pembongkaran setempat keramik toilet untuk mencari titik kebocoran pipa buang, sambung kembali, lalu aplikasikan cat anti-jamur.', 'in_progress', NULL, NULL, '2026-10-30 22:27:51', '2026-10-30 22:27:51'),
(4, 3, NULL, 'Retak Diagonal Struktural pada Balok Beton Sayap Timur Lab Mesin', 'Workshop Lab Mesin Lantai 1, As B-4 Balok Utama Penopang Lantai 2', 'Ditemukan retakan diagonal dengan lebar celah sekitar 1.8 mm pada balok beton penyangga lantai 2 di dekat tumpuan kolom. Retakan mengindikasikan tegangan geser berlebih akibat beban getaran mesin bubut di atasnya.', 'critical', 'Pasang perancah (shoring) penopang sementara di bawah balok. Lakukan uji NDT (Non-Destructive Testing) ultrasonic dan injeksi resin epoxy struktural oleh kontraktor spesialis.', 'open', NULL, NULL, '2026-10-30 22:27:51', '2026-10-30 22:27:51'),
(5, 3, NULL, 'Kabel Suplai Daya 3-Fasa Tanpa Pipa Konduit di Jalur Pejalan Kaki', 'Area Selasar Terbuka Penghubung Gedung Teori dan Bengkel Mesin', 'Kabel NYY 4x16mm² melintang di lantai tanpa pipa pelindung galvanis/konduit PVC tebal, berisiko tinggi terinjak, terlindas forklift ringan, atau tersengat arus bocor.', 'high', 'Tanam kabel di bawah lantai menggunakan pipa duct atau naikkan ke tray kabel gantung setinggi minimal 2.8 meter.', 'open', NULL, NULL, '2026-10-30 22:27:51', '2026-10-30 22:27:51'),
(6, 4, NULL, 'Korosi Sambungan Plat Buhul Rangka Baja Kuda-kuda Atap', 'Rangka Baja Atap Zona Barat di atas Tribun Penonton Sektor 3', 'Plat buhul penyambung profil pipa baja atap mengalami pengkaratan permukaan dengan serpihan karat mengelupas sedalam 0.5 mm karena tetesan kondensasi atap seng.', 'high', 'Bersihkan karat menggunakan sikat kawat mekanis, aplikasikan primer zink-chromate anti-karat 2 lapis dan top-coat polyurethane.', 'open', NULL, NULL, '2026-10-30 22:27:51', '2026-10-30 22:27:51'),
(7, 5, 96, 'Dinding blok a', 'dinding', 'ahhahasaskaksasakjsajsabjs', 'medium', 'jajdhuahsashajsha', 'open', NULL, NULL, '2026-10-30 22:57:18', '2026-10-30 22:57:18'),
(8, 7, NULL, 'hbhbhb', 'dinding', 'jjbbj', 'medium', 'jhhh', 'open', NULL, NULL, '2026-10-30 23:53:16', '2026-10-30 23:53:16'),
(9, 7, NULL, 'hh', 'dinding', 'jjj', 'medium', 'jjj', 'open', NULL, NULL, '2026-10-30 23:53:34', '2026-10-30 23:53:34');

-- --------------------------------------------------------

--
-- Table structure for table `inspection_reviews`
--

CREATE TABLE `inspection_reviews` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `inspection_id` bigint(20) UNSIGNED NOT NULL,
  `reviewer_id` bigint(20) UNSIGNED NOT NULL,
  `decision` enum('approved','revision') NOT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `inspection_reviews`
--

INSERT INTO `inspection_reviews` (`id`, `inspection_id`, `reviewer_id`, `decision`, `notes`, `created_at`) VALUES
(1, 1, 1, 'approved', 'Laporan inspeksi sangat memuaskan, data temuan relevan dan bukti foto jelas.', '2026-10-30 22:27:51'),
(2, 2, 1, 'approved', 'Hasil pemeriksaan diverifikasi sesuai standar sanitasi rumah sakit.', '2026-10-30 22:27:51'),
(3, 4, 1, 'revision', 'Harap lengkapi dokumentasi foto pengukuran tebal penampang baja yang terkorosi.', '2026-10-30 22:27:51'),
(4, 5, 1, 'approved', '', '2026-10-30 23:02:16');

-- --------------------------------------------------------

--
-- Table structure for table `inspeksi`
--

CREATE TABLE `inspeksi` (
  `id` int(11) NOT NULL,
  `nomor_laporan` varchar(50) NOT NULL,
  `tanggal_inspeksi` date NOT NULL,
  `lokasi` varchar(255) NOT NULL,
  `jenis_bangunan` varchar(100) NOT NULL,
  `jenis_kerusakan` varchar(100) NOT NULL,
  `tingkat_kerusakan` enum('ringan','sedang','berat') NOT NULL,
  `deskripsi` text NOT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `status` enum('dilaporkan','diproses','selesai') DEFAULT 'dilaporkan',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `inspeksi`
--

INSERT INTO `inspeksi` (`id`, `nomor_laporan`, `tanggal_inspeksi`, `lokasi`, `jenis_bangunan`, `jenis_kerusakan`, `tingkat_kerusakan`, `deskripsi`, `foto`, `status`, `created_at`, `updated_at`) VALUES
(1, 'INSP/001/2024', '2024-01-15', 'Gedung A Lantai 3', 'Perkantoran', 'Retak dinding', 'ringan', 'Retak rambut sepanjang 2 meter di dinding barat', NULL, 'selesai', '2026-10-06 14:31:11', '2026-10-06 14:31:11'),
(2, 'INSP/002/2024', '2024-01-18', 'Gedung B Lantai 1', 'Sekolah', 'Kebocoran atap', 'sedang', 'Bocor di beberapa titik saat hujan deras', NULL, 'diproses', '2026-10-06 14:31:11', '2026-10-06 14:31:11'),
(3, 'INSP/003/2024', '2024-01-20', 'Masjid Al-Hidayah', 'Tempat Ibadah', 'Kerusakan plafon', 'berat', 'Plafon ambles di area tengah seluas 4m2', NULL, 'dilaporkan', '2026-10-06 14:31:11', '2026-10-06 14:31:11');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('admin','user') NOT NULL DEFAULT 'user',
  `phone` varchar(25) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `last_login_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `username`, `email`, `password_hash`, `role`, `phone`, `is_active`, `last_login_at`, `created_at`, `updated_at`) VALUES
(1, 'Administrator', 'admin', 'admin@inspeksi.local', '$2y$10$6Orofkd1jQ5b2OjOH5toueSOvh8hP1sZQj.KJoTbai4luKc.eDkxu', 'admin', '081234567890', 1, '2026-12-02 22:52:44', '2026-10-30 22:27:50', '2026-12-02 15:52:44'),
(2, 'Dwi Gifa Sefani Putri', 'puput', 'puput@inspeksi.local', '$2y$10$0kUYRxXxOXo4rOVc58xmr.OmipyE2Sol1xLLxSrrnb2J0vMvtyBw2', 'user', '081234567891', 1, '2026-12-02 22:51:30', '2026-10-30 22:27:50', '2026-12-02 15:51:30'),
(3, 'Layra Amarsha', 'layra', 'layra@inspeksi.local', '$2y$10$0kUYRxXxOXo4rOVc58xmr.OmipyE2Sol1xLLxSrrnb2J0vMvtyBw2', 'user', '081234567892', 1, '2026-12-02 22:51:44', '2026-10-30 22:27:50', '2026-12-02 15:51:44'),
(4, 'Agung Rifandi', 'agung', 'agung@inspeksi.local', '$2y$10$0kUYRxXxOXo4rOVc58xmr.OmipyE2Sol1xLLxSrrnb2J0vMvtyBw2', 'user', '081234567893', 1, '2026-10-31 06:52:43', '2026-10-30 22:27:50', '2026-10-30 23:52:43'),
(5, 'Memasya Elsha Julidda', 'elsha', 'elsha@inspeksi.local', '$2y$10$0kUYRxXxOXo4rOVc58xmr.OmipyE2Sol1xLLxSrrnb2J0vMvtyBw2', 'user', '081234567894', 1, NULL, '2026-10-30 22:27:50', '2026-10-30 22:27:50'),
(6, 'Budi Santoso, S.T.', 'budi', 'budi@inspeksi.local', '$2y$10$0kUYRxXxOXo4rOVc58xmr.OmipyE2Sol1xLLxSrrnb2J0vMvtyBw2', 'user', '081234567895', 1, NULL, '2026-10-30 22:27:50', '2026-10-30 22:27:50');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_log_user_time` (`user_id`,`created_at`),
  ADD KEY `idx_log_entity` (`entity_type`,`entity_id`);

--
-- Indexes for table `buildings`
--
ALTER TABLE `buildings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`),
  ADD KEY `fk_building_creator` (`created_by`),
  ADD KEY `idx_building_location` (`province`,`city`,`district`),
  ADD KEY `idx_building_status` (`status`);

--
-- Indexes for table `checklist_items`
--
ALTER TABLE `checklist_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_checklist_category` (`category_id`,`is_active`);

--
-- Indexes for table `finding_photos`
--
ALTER TABLE `finding_photos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_photo_uploader` (`uploaded_by`),
  ADD KEY `idx_photo_finding` (`finding_id`);

--
-- Indexes for table `follow_ups`
--
ALTER TABLE `follow_ups`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_followup_creator` (`created_by`),
  ADD KEY `idx_followup_finding` (`finding_id`,`created_at`);

--
-- Indexes for table `inspections`
--
ALTER TABLE `inspections`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `inspection_number` (`inspection_number`),
  ADD KEY `fk_inspection_creator` (`created_by`),
  ADD KEY `idx_inspection_assignee_status` (`assigned_user_id`,`status`),
  ADD KEY `idx_inspection_schedule` (`scheduled_date`),
  ADD KEY `idx_inspection_building` (`building_id`);

--
-- Indexes for table `inspection_categories`
--
ALTER TABLE `inspection_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `inspection_details`
--
ALTER TABLE `inspection_details`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_inspection_checklist` (`inspection_id`,`checklist_item_id`),
  ADD KEY `fk_detail_checklist` (`checklist_item_id`);

--
-- Indexes for table `inspection_findings`
--
ALTER TABLE `inspection_findings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_finding_detail` (`detail_id`),
  ADD KEY `idx_finding_status_priority` (`follow_up_status`,`priority`),
  ADD KEY `idx_finding_inspection` (`inspection_id`);

--
-- Indexes for table `inspection_reviews`
--
ALTER TABLE `inspection_reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_review_reviewer` (`reviewer_id`),
  ADD KEY `idx_review_inspection` (`inspection_id`,`created_at`);

--
-- Indexes for table `inspeksi`
--
ALTER TABLE `inspeksi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `buildings`
--
ALTER TABLE `buildings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `checklist_items`
--
ALTER TABLE `checklist_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `finding_photos`
--
ALTER TABLE `finding_photos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `follow_ups`
--
ALTER TABLE `follow_ups`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `inspections`
--
ALTER TABLE `inspections`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `inspection_categories`
--
ALTER TABLE `inspection_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `inspection_details`
--
ALTER TABLE `inspection_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=116;

--
-- AUTO_INCREMENT for table `inspection_findings`
--
ALTER TABLE `inspection_findings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `inspection_reviews`
--
ALTER TABLE `inspection_reviews`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `inspeksi`
--
ALTER TABLE `inspeksi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD CONSTRAINT `fk_log_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `buildings`
--
ALTER TABLE `buildings`
  ADD CONSTRAINT `fk_building_creator` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `checklist_items`
--
ALTER TABLE `checklist_items`
  ADD CONSTRAINT `fk_checklist_category` FOREIGN KEY (`category_id`) REFERENCES `inspection_categories` (`id`);

--
-- Constraints for table `finding_photos`
--
ALTER TABLE `finding_photos`
  ADD CONSTRAINT `fk_photo_finding` FOREIGN KEY (`finding_id`) REFERENCES `inspection_findings` (`id`),
  ADD CONSTRAINT `fk_photo_uploader` FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `follow_ups`
--
ALTER TABLE `follow_ups`
  ADD CONSTRAINT `fk_followup_creator` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `fk_followup_finding` FOREIGN KEY (`finding_id`) REFERENCES `inspection_findings` (`id`);

--
-- Constraints for table `inspections`
--
ALTER TABLE `inspections`
  ADD CONSTRAINT `fk_inspection_assignee` FOREIGN KEY (`assigned_user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `fk_inspection_building` FOREIGN KEY (`building_id`) REFERENCES `buildings` (`id`),
  ADD CONSTRAINT `fk_inspection_creator` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`);

--
-- Constraints for table `inspection_details`
--
ALTER TABLE `inspection_details`
  ADD CONSTRAINT `fk_detail_checklist` FOREIGN KEY (`checklist_item_id`) REFERENCES `checklist_items` (`id`),
  ADD CONSTRAINT `fk_detail_inspection` FOREIGN KEY (`inspection_id`) REFERENCES `inspections` (`id`);

--
-- Constraints for table `inspection_findings`
--
ALTER TABLE `inspection_findings`
  ADD CONSTRAINT `fk_finding_detail` FOREIGN KEY (`detail_id`) REFERENCES `inspection_details` (`id`),
  ADD CONSTRAINT `fk_finding_inspection` FOREIGN KEY (`inspection_id`) REFERENCES `inspections` (`id`);

--
-- Constraints for table `inspection_reviews`
--
ALTER TABLE `inspection_reviews`
  ADD CONSTRAINT `fk_review_inspection` FOREIGN KEY (`inspection_id`) REFERENCES `inspections` (`id`),
  ADD CONSTRAINT `fk_review_reviewer` FOREIGN KEY (`reviewer_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
