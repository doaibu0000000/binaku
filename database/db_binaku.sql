/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19  Distrib 10.11.16-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: db_binaku
-- ------------------------------------------------------
-- Server version	10.11.16-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Current Database: `db_binaku`
--

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `db_binaku` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */;

USE `db_binaku`;

--
-- Table structure for table `absensi_anak`
--

DROP TABLE IF EXISTS `absensi_anak`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `absensi_anak` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `anak_id` int(10) unsigned NOT NULL,
  `tanggal` date NOT NULL,
  `status` enum('hadir','sakit','izin','alpa') NOT NULL DEFAULT 'hadir',
  `keterangan` varchar(255) DEFAULT NULL,
  `dicatat_user_id` int(10) unsigned DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_absen_anak` (`anak_id`,`tanggal`),
  CONSTRAINT `fk_absanak_anak` FOREIGN KEY (`anak_id`) REFERENCES `anak` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=39 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `absensi_anak`
--

LOCK TABLES `absensi_anak` WRITE;
/*!40000 ALTER TABLE `absensi_anak` DISABLE KEYS */;
INSERT INTO `absensi_anak` VALUES
(1,1,'2026-10-26','hadir',NULL,1,'2026-10-27 11:54:42'),
(2,2,'2026-10-26','hadir',NULL,1,'2026-10-27 11:54:42'),
(3,3,'2026-10-26','hadir',NULL,1,'2026-10-27 11:54:42'),
(4,4,'2026-10-26','sakit',NULL,1,'2026-10-27 11:54:42'),
(5,5,'2026-10-26','hadir',NULL,1,'2026-10-27 11:54:42'),
(6,6,'2026-10-26','izin',NULL,1,'2026-10-27 11:54:42'),
(7,7,'2026-10-26','hadir',NULL,1,'2026-10-27 11:54:42'),
(8,8,'2026-10-26','hadir',NULL,1,'2026-10-27 11:54:42'),
(9,9,'2026-10-26','hadir',NULL,1,'2026-10-27 11:54:42'),
(10,1,'2026-10-25','hadir',NULL,1,'2026-10-27 11:54:42'),
(11,2,'2026-10-25','alpa',NULL,1,'2026-10-27 11:54:42'),
(12,3,'2026-10-25','hadir',NULL,1,'2026-10-27 11:54:42'),
(13,4,'2026-10-25','hadir',NULL,1,'2026-10-27 11:54:42'),
(14,5,'2026-10-25','hadir',NULL,1,'2026-10-27 11:54:42'),
(15,6,'2026-10-25','hadir',NULL,1,'2026-10-27 11:54:42'),
(16,7,'2026-10-25','hadir',NULL,1,'2026-10-27 11:54:42'),
(17,8,'2026-10-25','hadir',NULL,1,'2026-10-27 11:54:42'),
(18,9,'2026-10-25','hadir',NULL,1,'2026-10-27 11:54:42'),
(19,1,'2026-10-24','hadir',NULL,1,'2026-10-27 11:54:42'),
(20,2,'2026-10-24','hadir',NULL,1,'2026-10-27 11:54:42'),
(21,3,'2026-10-24','hadir',NULL,1,'2026-10-27 11:54:42'),
(22,4,'2026-10-24','hadir',NULL,1,'2026-10-27 11:54:42'),
(23,5,'2026-10-24','sakit',NULL,1,'2026-10-27 11:54:42'),
(24,6,'2026-10-24','hadir',NULL,1,'2026-10-27 11:54:42'),
(25,7,'2026-10-24','hadir',NULL,1,'2026-10-27 11:54:42'),
(26,8,'2026-10-24','hadir',NULL,1,'2026-10-27 11:54:42'),
(27,9,'2026-10-24','izin',NULL,1,'2026-10-27 11:54:42'),
(28,1,'2026-10-27','hadir',NULL,1,'2026-10-27 11:55:34'),
(29,4,'2026-11-14','sakit',NULL,1,'2026-11-14 07:22:03'),
(30,9,'2026-11-14','hadir',NULL,1,'2026-11-14 07:22:03'),
(31,1,'2026-11-14','hadir',NULL,1,'2026-11-14 07:22:03'),
(32,2,'2026-11-14','hadir',NULL,1,'2026-11-14 07:22:03'),
(33,8,'2026-11-14','hadir',NULL,1,'2026-11-14 07:22:03'),
(34,7,'2026-11-14','hadir',NULL,1,'2026-11-14 07:22:03'),
(35,6,'2026-11-14','hadir',NULL,1,'2026-11-14 07:22:03'),
(36,5,'2026-11-14','hadir',NULL,1,'2026-11-14 07:22:03'),
(37,3,'2026-11-14','hadir',NULL,1,'2026-11-14 07:22:03'),
(38,1,'2026-11-10','sakit','Demam ringan dan batuk, sedang istirahat di rumah.',1,'2026-11-14 21:46:46');
/*!40000 ALTER TABLE `absensi_anak` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `absensi_guru`
--

DROP TABLE IF EXISTS `absensi_guru`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `absensi_guru` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `guru_id` int(10) unsigned NOT NULL,
  `tanggal` date NOT NULL,
  `status` enum('hadir','sakit','izin','alpa') NOT NULL DEFAULT 'hadir',
  `keterangan` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_absen_guru` (`guru_id`,`tanggal`),
  CONSTRAINT `fk_absguru_guru` FOREIGN KEY (`guru_id`) REFERENCES `guru` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `absensi_guru`
--

LOCK TABLES `absensi_guru` WRITE;
/*!40000 ALTER TABLE `absensi_guru` DISABLE KEYS */;
/*!40000 ALTER TABLE `absensi_guru` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `anak`
--

DROP TABLE IF EXISTS `anak`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `anak` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `nik` varchar(20) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `jenis_kelamin` enum('L','P') NOT NULL DEFAULT 'L',
  `tanggal_lahir` date NOT NULL,
  `alamat` varchar(255) DEFAULT NULL,
  `anak_ke` varchar(10) DEFAULT NULL COMMENT 'anak ke-berapa',
  `tahun_masuk` varchar(9) DEFAULT NULL COMMENT 'tahun ajaran masuk (baru sekolah)',
  `kelas_id` int(10) unsigned NOT NULL,
  `ortu_user_id` int(10) unsigned DEFAULT NULL COMMENT 'akun orang tua tertaut',
  `status` enum('aktif','lulus','keluar') NOT NULL DEFAULT 'aktif',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_anak_nik` (`nik`),
  KEY `fk_anak_kelas` (`kelas_id`),
  KEY `fk_anak_ortu` (`ortu_user_id`),
  CONSTRAINT `fk_anak_kelas` FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id`),
  CONSTRAINT `fk_anak_ortu` FOREIGN KEY (`ortu_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `anak`
--

LOCK TABLES `anak` WRITE;
/*!40000 ALTER TABLE `anak` DISABLE KEYS */;
INSERT INTO `anak` VALUES
(1,'3201234567890001','Dafit Nur Holik','L','2021-03-12','Jl. Melati No. 5, Kel. Sukamaju','1','2026/2027',3,2,'aktif','2026-10-27 11:54:42'),
(2,'3201234567890002','Desi Kurniasih','P','2021-05-02','Jl. Anggrek No. 12','2','2026/2027',3,NULL,'aktif','2026-10-27 11:54:42'),
(3,'3201234567890003','Ulfiatin Tiara F','P','2020-11-20','Jl. Kenanga No. 8','1','2025/2026',4,NULL,'aktif','2026-10-27 11:54:42'),
(4,'3201234567890004','Ahmad Fauzan','L','2020-08-17','Jl. Mawar No. 3','2','2025/2026',4,NULL,'aktif','2026-10-27 11:54:42'),
(5,'3201234567890005','Siti Khadijah','P','2019-09-30','Jl. Dahlia No. 21','1','2024/2025',5,NULL,'aktif','2026-10-27 11:54:42'),
(6,'3201234567890006','Rizky Maulana','L','2021-01-25','Jl. Flamboyan No. 7','3','2026/2027',3,NULL,'aktif','2026-10-27 11:54:42'),
(7,'3201234567890007','Nabila Zahra','P','2019-12-05','Jl. Cempaka No. 14','1','2024/2025',5,NULL,'aktif','2026-10-27 11:54:42'),
(8,'3201234567890008','Farhan Abdillah','L','2022-02-14','Jl. Teratai No. 2','1','2026/2027',1,NULL,'aktif','2026-10-27 11:54:42'),
(9,'3201234567890009','Aisyah Putri','P','2020-06-08','Jl. Sakura No. 9','2','2025/2026',2,NULL,'aktif','2026-10-27 11:54:42');
/*!40000 ALTER TABLE `anak` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `dokumentasi`
--

DROP TABLE IF EXISTS `dokumentasi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `dokumentasi` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `kelas_id` int(10) unsigned DEFAULT NULL,
  `judul` varchar(150) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `tanggal` date NOT NULL,
  `foto` varchar(100) NOT NULL COMMENT 'nama file di assets/img/dokumentasi',
  `guru_user_id` int(10) unsigned DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_dok_guru` (`guru_user_id`),
  KEY `fk_dok_kelas` (`kelas_id`),
  CONSTRAINT `fk_dok_guru` FOREIGN KEY (`guru_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_dok_kelas` FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `dokumentasi`
--

LOCK TABLES `dokumentasi` WRITE;
/*!40000 ALTER TABLE `dokumentasi` DISABLE KEYS */;
/*!40000 ALTER TABLE `dokumentasi` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `guru`
--

DROP TABLE IF EXISTS `guru`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `guru` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(10) unsigned NOT NULL,
  `jenis_kelamin` enum('L','P') NOT NULL DEFAULT 'P',
  `kelas_id` int(10) unsigned DEFAULT NULL COMMENT 'kelas wali',
  `kelas_pendamping_id` int(10) unsigned DEFAULT NULL COMMENT 'kelas pendampingan',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_guru_user` (`user_id`),
  UNIQUE KEY `uq_guru_kelas` (`kelas_id`),
  KEY `idx_guru_pendamping` (`kelas_pendamping_id`),
  KEY `fk_guru_kelas` (`kelas_id`),
  CONSTRAINT `fk_guru_kelas` FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_guru_pendamping` FOREIGN KEY (`kelas_pendamping_id`) REFERENCES `kelas` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_guru_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `guru`
--

LOCK TABLES `guru` WRITE;
/*!40000 ALTER TABLE `guru` DISABLE KEYS */;
INSERT INTO `guru` VALUES
(1,1,'P',3,NULL,'2026-10-27 11:54:42'),
(5,6,'L',4,NULL,'2026-10-28 10:45:57'),
(21,13,'L',5,NULL,'2026-10-28 21:38:41');
/*!40000 ALTER TABLE `guru` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `hafalan`
--

DROP TABLE IF EXISTS `hafalan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `hafalan` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `anak_id` int(10) unsigned NOT NULL,
  `kategori` enum('surat','doa','hadits','iqra') NOT NULL DEFAULT 'surat',
  `judul` varchar(150) NOT NULL COMMENT 'mis. Iqra jilid 2 / Surat Al-Fatihah',
  `status` enum('lancar','proses','belum_lancar') NOT NULL DEFAULT 'proses',
  `catatan` varchar(255) DEFAULT NULL,
  `target_murojaah` varchar(180) DEFAULT NULL,
  `catatan_ortu` varchar(255) DEFAULT NULL,
  `murojaah_at` datetime DEFAULT NULL,
  `guru_user_id` int(10) unsigned DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_hafalan_anak` (`anak_id`),
  CONSTRAINT `fk_hafalan_anak` FOREIGN KEY (`anak_id`) REFERENCES `anak` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `hafalan`
--

LOCK TABLES `hafalan` WRITE;
/*!40000 ALTER TABLE `hafalan` DISABLE KEYS */;
INSERT INTO `hafalan` VALUES
(1,1,'iqra','Iqra jilid 2','lancar',NULL,NULL,NULL,NULL,1,'2026-10-27','2026-10-27 11:54:42'),
(2,1,'surat','Surat Al-Fatihah','lancar',NULL,NULL,NULL,NULL,1,'2026-10-27','2026-10-27 11:54:42'),
(3,1,'surat','Surat An-Nas','proses','Ayat terakhir sering terlewat','Ulang ayat 4-6 sebanyak 3 kali selepas Maghrib',NULL,NULL,1,'2026-10-27','2026-10-27 11:54:42'),
(4,2,'surat','Surat Al-Fatihah','lancar',NULL,NULL,NULL,NULL,1,'2026-10-27','2026-10-27 11:54:42'),
(5,2,'surat','Surat Al-Ikhlas','belum_lancar','Perlu diulang di rumah setiap sore','Dibaca bersama orang tua sebelum tidur',NULL,NULL,1,'2026-10-27','2026-10-27 11:54:42'),
(6,3,'surat','Surat Al-Fatihah','belum_lancar','Masih dengan bantuan guru',NULL,NULL,NULL,6,'2026-10-27','2026-10-27 11:54:42'),
(7,4,'surat','Surat An-Nas','proses',NULL,NULL,NULL,NULL,6,'2026-10-27','2026-10-27 11:54:42'),
(8,5,'surat','Surat Al-Falaq','lancar',NULL,NULL,NULL,NULL,13,'2026-10-27','2026-10-27 11:54:42');
/*!40000 ALTER TABLE `hafalan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `info_sekolah`
--

DROP TABLE IF EXISTS `info_sekolah`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `info_sekolah` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `kunci` varchar(50) NOT NULL,
  `nilai` text DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_info_kunci` (`kunci`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `info_sekolah`
--

LOCK TABLES `info_sekolah` WRITE;
/*!40000 ALTER TABLE `info_sekolah` DISABLE KEYS */;
INSERT INTO `info_sekolah` VALUES
(1,'nama_sekolah','TKQ Binaul Iman'),
(2,'alamat','Perumahan Klari Indah Permata No. M72a, Kecamatan Klari, Kabupaten Karawang, Jawa Barat 41371.'),
(3,'email','admin@binauliman.sch.id'),
(4,'telepon','087883545618'),
(5,'jam_operasional','Senin - Jumat, 07.00 - 11.30 WIB (PG Siang: 12.30 - 15.30)'),
(6,'kepala_sekolah','Ustadzah Hj. Siti Maryam, S.Pd.I'),
(7,'tahun_ajaran','2026/2027'),
(8,'semester','Ganjil');
/*!40000 ALTER TABLE `info_sekolah` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `kegiatan_sekolah`
--

DROP TABLE IF EXISTS `kegiatan_sekolah`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `kegiatan_sekolah` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `judul` varchar(150) NOT NULL,
  `kategori` enum('kegiatan','pengumuman','libur','parenting') NOT NULL DEFAULT 'kegiatan',
  `sasaran` enum('semua','orangtua','guru') NOT NULL DEFAULT 'semua',
  `deskripsi` text DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `kegiatan_sekolah`
--

LOCK TABLES `kegiatan_sekolah` WRITE;
/*!40000 ALTER TABLE `kegiatan_sekolah` DISABLE KEYS */;
INSERT INTO `kegiatan_sekolah` VALUES
(1,'Pengenalan Huruf Hijaiyah','kegiatan','semua','Kegiatan mengenal huruf hijaiyah melalui media kartu dan lagu.','2026-10-29','2026-10-27 11:54:42'),
(2,'Sholat Dhuha Berjamaah','kegiatan','semua','Pembiasaan sholat dhuha berjamaah setiap pagi Jumat.','2026-10-31','2026-10-27 11:54:42'),
(3,'Parenting: Peran Orang Tua','parenting','orangtua','Seminar parenting bersama orang tua murid di aula sekolah.','2026-11-03','2026-10-27 11:54:42');
/*!40000 ALTER TABLE `kegiatan_sekolah` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `kelas`
--

DROP TABLE IF EXISTS `kelas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `kelas` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(60) NOT NULL,
  `kelompok_usia` varchar(30) DEFAULT NULL,
  `kapasitas` smallint(5) unsigned NOT NULL DEFAULT 20,
  `urutan` tinyint(3) unsigned NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `kelas`
--

LOCK TABLES `kelas` WRITE;
/*!40000 ALTER TABLE `kelas` DISABLE KEYS */;
INSERT INTO `kelas` VALUES
(1,'Playgroup Pagi','3 - 4 Tahun',16,4),
(2,'Playgroup Siang','3 - 4 Tahun',16,5),
(3,'TK A','4 - 5 Tahun',20,1),
(4,'TK B1','5 - 6 Tahun',20,2),
(5,'TK B2','5 - 6 Tahun',20,3);
/*!40000 ALTER TABLE `kelas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pengajuan_izin`
--

DROP TABLE IF EXISTS `pengajuan_izin`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `pengajuan_izin` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `anak_id` int(10) unsigned NOT NULL,
  `ortu_user_id` int(10) unsigned NOT NULL,
  `tanggal` date NOT NULL,
  `jenis` enum('sakit','izin') NOT NULL DEFAULT 'sakit',
  `alasan` varchar(255) NOT NULL,
  `status` enum('menunggu','disetujui','ditolak') NOT NULL DEFAULT 'menunggu',
  `catatan_guru` varchar(255) DEFAULT NULL,
  `diproses_user_id` int(10) unsigned DEFAULT NULL,
  `diproses_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_izin_anak_tgl` (`anak_id`,`tanggal`),
  KEY `fk_izin_ortu` (`ortu_user_id`),
  KEY `fk_izin_guru` (`diproses_user_id`),
  CONSTRAINT `fk_izin_anak` FOREIGN KEY (`anak_id`) REFERENCES `anak` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_izin_guru` FOREIGN KEY (`diproses_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_izin_ortu` FOREIGN KEY (`ortu_user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pengajuan_izin`
--

LOCK TABLES `pengajuan_izin` WRITE;
/*!40000 ALTER TABLE `pengajuan_izin` DISABLE KEYS */;
INSERT INTO `pengajuan_izin` VALUES
(1,1,2,'2026-11-10','sakit','Demam ringan dan batuk, sedang istirahat di rumah.','disetujui','Semoga ananda Dafit lekas sembuh.',1,'2026-11-10 07:20:00','2026-11-14 21:46:46');
/*!40000 ALTER TABLE `pengajuan_izin` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `perkembangan`
--

DROP TABLE IF EXISTS `perkembangan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `perkembangan` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `anak_id` int(10) unsigned NOT NULL,
  `tanggal` date NOT NULL,
  `aspek` enum('nam','fisik','kognitif','bahasa','sosem','seni') NOT NULL DEFAULT 'nam' COMMENT '6 aspek tumbuh kembang PAUD/TKQ',
  `kegiatan` varchar(255) NOT NULL,
  `fokus` enum('fokus','cukup','kurang') NOT NULL DEFAULT 'fokus',
  `bintang` tinyint(3) unsigned NOT NULL DEFAULT 3 COMMENT 'penilaian 1-5',
  `perlu_diperbaiki` text DEFAULT NULL,
  `catatan` text DEFAULT NULL,
  `guru_user_id` int(10) unsigned DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_aktivitas_anak` (`anak_id`),
  CONSTRAINT `fk_aktivitas_anak` FOREIGN KEY (`anak_id`) REFERENCES `anak` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `perkembangan`
--

LOCK TABLES `perkembangan` WRITE;
/*!40000 ALTER TABLE `perkembangan` DISABLE KEYS */;
INSERT INTO `perkembangan` VALUES
(1,1,'2026-10-26','nam','Hafalan Iqra jilid 2','fokus',5,'Melafalkan huruf dzal masih perlu pendampingan','Sangat semangat mengikuti pelajaran',1,'2026-10-27 11:54:42'),
(2,2,'2026-10-26','nam','Doa sehari-hari','cukup',4,'Perlu membiasakan doa sebelum makan di rumah',NULL,1,'2026-10-27 11:54:42'),
(3,3,'2026-10-26','fisik','Menulis huruf hijaiyah','kurang',3,'Pegangan pensil masih salah, perlu dilatih memegang pensil','Mudah terdistraksi saat menulis',6,'2026-10-27 11:54:42'),
(4,4,'2026-10-26','nam','Hafalan surat pendek','fokus',4,'Lafal ha pada Al-Fatihah perlu diperhalus',NULL,6,'2026-10-27 11:54:42'),
(5,5,'2026-10-26','sosem','Adab dan akhlak','fokus',5,NULL,'Contoh yang baik bagi teman-temannya',13,'2026-10-27 11:54:42');
/*!40000 ALTER TABLE `perkembangan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','guru','orangtua') NOT NULL DEFAULT 'orangtua',
  `no_hp` varchar(25) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_users_email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES
(1,'Bu Nur Aisyah','guru@binauliman.sch.id','$2y$10$b2rPfb7MVu8wLGqMK.APROzlzGBzhRLd86tI6oHon5MR/1uZQf2mm','guru','081234567890',NULL,1,'2026-10-27 11:54:42'),
(2,'Bpk. Ahmad','ortu.demo@gmail.com','$2y$10$3Sw/GseOXNYcpVfVHoWkDehk7SO9cnoQZ7z6jXuNsDaiGz3Qim3fq','orangtua','081298765432',NULL,1,'2026-10-27 11:54:42'),
(6,'Agung Ajalah','doaibulogin@gmail.com','$2y$12$xA6CZie6GckypiQ9YoByseX2JYlq6ADhJT24ag7dJjkQcTY7GL8UO','guru','083865945442','foto-6-1793174315.png',1,'2026-10-28 10:45:57'),
(13,'Ahmad','doaibulogin2@gmail.com','$2y$12$bgCayWOON/mF11r.L5IgRO7ZFHPxUsPsPwkVMiicpmJDvhU95bCQy','guru','',NULL,1,'2026-10-28 21:38:41'),
(14,'Administrator','admin@binauliman.sch.id','$2y$12$N.cz1OB2fwxqTVCUEQpko.a0f5ZHrKJXcN0gt9Z4LqSNTn9yHzkXy','admin',NULL,NULL,1,'2026-11-14 06:57:32');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'db_binaku'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-11-15  5:12:08
