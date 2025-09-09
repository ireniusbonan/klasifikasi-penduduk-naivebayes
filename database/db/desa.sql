-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 09, 2025 at 04:53 PM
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
-- Database: `desa`
--

-- --------------------------------------------------------

--
-- Table structure for table `tabel_control`
--

CREATE TABLE `tabel_control` (
  `id` int(11) NOT NULL,
  `nama_desa` varchar(255) NOT NULL,
  `logo_desa` varchar(100) NOT NULL,
  `alamat` text NOT NULL,
  `maps` text NOT NULL,
  `email` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tabel_control`
--

INSERT INTO `tabel_control` (`id`, `nama_desa`, `logo_desa`, `alamat`, `maps`, `email`) VALUES
(1, 'Desa Watu Rambung', '1754740424.9413689736c8e5d27.png', 'Jln. Amba, Kecamatan Lembor, Kabupaten Manggarai Barat, Nusa Tenggara Timur.', '<iframe src=\"https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3075.709676800846!2d120.1899171737432!3d-8.740744589181919!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2db36300638be0d1%3A0xab98e815d322f2ab!2sKantor%20Desa%20Watu%20Rambung!5e1!3m2!1sid!2sid!4v1752909835327!5m2!1sid!2sid\" width=\"600\" height=\"450\" style=\"border:0;\" allowfullscreen=\"\" loading=\"lazy\" referrerpolicy=\"no-referrer-when-downgrade\"></iframe>', 'desawaturambung@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `tabel_dusun`
--

CREATE TABLE `tabel_dusun` (
  `id` int(11) NOT NULL,
  `dusun` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tabel_dusun`
--

INSERT INTO `tabel_dusun` (`id`, `dusun`) VALUES
(1, 'Bempo'),
(2, 'Sadang'),
(3, 'Amba 01'),
(4, 'Amba 02');

-- --------------------------------------------------------

--
-- Table structure for table `tabel_kependudukan`
--

CREATE TABLE `tabel_kependudukan` (
  `NO_KK` char(16) NOT NULL,
  `NIK` char(16) NOT NULL,
  `NAMA_LGKP` varchar(50) NOT NULL,
  `HBKEL` varchar(2) NOT NULL,
  `JK` tinyint(1) NOT NULL,
  `TMPT_LHR` varchar(30) NOT NULL,
  `TGL_LHR` date NOT NULL,
  `TAHUN` varchar(3) NOT NULL,
  `BULAN` varchar(2) NOT NULL,
  `HARI` varchar(2) NOT NULL,
  `NAMA_LGKP_AYAH` varchar(100) NOT NULL,
  `NAMA_LGKP_IBU` varchar(100) NOT NULL,
  `KECAMATAN` varchar(30) NOT NULL,
  `KELURAHAN` varchar(30) NOT NULL,
  `DSN` int(11) NOT NULL,
  `AGAMA` varchar(10) NOT NULL,
  `bantuan` varchar(2) NOT NULL,
  `jenis_bantuan` varchar(100) NOT NULL,
  `ibu_hamil` varchar(2) NOT NULL,
  `disabilitas` varchar(2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tabel_kependudukan`
--

INSERT INTO `tabel_kependudukan` (`NO_KK`, `NIK`, `NAMA_LGKP`, `HBKEL`, `JK`, `TMPT_LHR`, `TGL_LHR`, `TAHUN`, `BULAN`, `HARI`, `NAMA_LGKP_AYAH`, `NAMA_LGKP_IBU`, `KECAMATAN`, `KELURAHAN`, `DSN`, `AGAMA`, `bantuan`, `jenis_bantuan`, `ibu_hamil`, `disabilitas`) VALUES
('7503061001170005', '1302100901880001', 'Benediktus Niko ', '1', 1, 'Bempo', '1988-01-09', '37', '6', '12', 'AKMAL', 'YETTY DARZA', 'TILONGKABILA', 'BUTU', 1, 'katolik', '1', 'BPNT', '', '0'),
('5312061001220003', '5312060804030003', 'Elias Endi', '1', 1, 'Bempo', '1991-09-18', '33', '10', '19', 'Yohanes Artu', 'Magdalena', 'TILONGKABILA', 'BUTU', 2, 'islam', '0', '', '', '0'),
('5312071903900012', '5312070112020001', 'Alfridus', '1', 1, 'Wae Paiu', '1990-07-20', '35', '0', '5', ' Riko Fernanda', 'Erin', 'TILONGKABILA', 'BUTU', 2, 'katolik', '0', '', '', '0'),
('5312071903900011', '5312071208990003', 'Irenius', '1', 1, 'Kempo', '2002-04-23', '23', '3', '2', 'Sales Salbun', 'Paula', 'TILONGKABILA', 'BUTU', 1, 'katolik', '1', 'PKH', '', '0'),
('5312071903900013', '5312071904010003', 'Nanda Fitriani', '1', 2, 'Lembor', '2001-04-19', '24', '3', '6', 'Andri Fikri', 'Maria', 'TILONGKABILA', 'BUTU', 4, 'katolik', '0', '', '', '0'),
('5312071903900010', '5312072307050001', 'Salesius', '1', 1, 'Lembor', '1989-12-12', '35', '7', '9', 'Ahmad Belamang', 'Theresia', 'TILONGKABILA', 'BUTU', 4, 'katolik', '0', '', '', '0'),
('5312071903900024', '5312072307050002', 'Iren', '1', 1, 'Lembor', '1991-04-19', '34', '3', '19', 'Elias', 'Elisabet', 'TILONGKABILA', 'BUTU', 3, 'katolik', '1', 'PKH', '', '0'),
('5312071903900004', '5312075305820006', 'Kristoforus', '1', 1, 'Labuan Bajo', '1982-05-15', '43', '2', '6', 'Yohanes Watu', 'Maria Yosefina', 'TILONGKABILA', 'BUTU', 3, 'katolik', '0', '', '', '0'),
('7503062403160004', '7502012203100002', 'RAHMAT SUAIB', '9', 1, 'TILAMUTA', '2010-03-22', '11', '6', '20', 'WAHAB SUAIBA', 'NINING POMALINGO', 'TILONGKABILA', 'BUTU', 3, 'islam', '0', '', '', '0'),
('7503030602080028', '7503031510970001', 'Adrianus Moa Dolu', '4', 1, 'LIMEHE TIMUR', '1997-11-20', '27', '8', '1', 'KARIM ADAM', 'MARYAM IDRIS', 'TILONGKABILA', 'BUTU', 1, 'islam', '0', '', '', '0'),
('7503061108160004', '7503060111850001', 'ISMAIL DJAFAR', '1', 1, 'KABILA', '1984-04-23', '37', '1', '23', 'DJAFAR ADAM', 'AMINAH RAHMAN', 'TILONGKABILA', 'BUTU', 2, 'islam', '1', 'BLT', '', '0'),
('7503061001170005', '7503061208170001', 'Kornelius Edo', '9', 1, 'Sadang ', '1997-07-17', '28', '0', '4', 'ARIF FAREZA', 'SELVIANA HASAN', 'TILONGKABILA', 'BUTU', 3, 'katolik', '0', '', '', '0'),
('7503061211100005', '7503061308840001', 'YUMAN TALANGO', '1', 1, 'GORONTALO', '1984-08-13', '36', '10', '4', 'KARIM TALANGO', 'HAMI MASILI', 'TILONGKABILA', 'BUTU', 1, 'islam', '0', '', '', '0'),
('7503061302080124', '7503061705470001', 'BAHRUDIN KARIM', '7', 1, 'GORONTALO', '1947-05-17', '74', '0', '28', 'DINGGI KARIM', 'HAPISA HUSAIN', 'TILONGKABILA', 'BUTU', 1, 'islam', '', '', '', '0'),
('7503062403160004', '7503062306700001', 'WAHAB SUAIBA', '1', 1, 'GORONTALO', '1970-06-23', '50', '11', '23', 'HAJI SUAIBA', 'AISARI MOTI', 'TILONGKABILA', 'BUTU', 3, 'islam', '1', 'BST', '', '0'),
('7503061406120004', '750306251187002', 'ABD RAHMAN MOKO', '1', 1, 'ABD RAHMAN MOKO', '1987-11-25', '33', '6', '21', 'RISMAN MOKO', 'ASNA MALANGI', 'TILONGKABILA', 'BUTU', 3, 'islam', '0', '', '', '0'),
('7503061302080160', '7503064206670001', 'HARLIN DJAFAR', '3', 2, 'GORONTALO', '1967-06-02', '54', '0', '15', 'ARDIN JAFAR', 'ADE HASAN', 'TILONGKABILA', 'BUTU', 2, 'islam', '', '', '0', '0'),
('7503062705190003', '7505020511640001', 'SONI MANYOE', '1', 1, 'TOLANGO', '1984-11-05', '36', '7', '11', 'HAMSA MANYOE', 'MUNA KAI', 'TILONGKABILA', 'BUTU', 2, 'islam', '0', '', '', '0'),
('7503062401140002', '7571030805610001', 'SARJANA MILE', '1', 1, 'GORONTALO', '1961-05-08', '60', '1', '8', 'NAKI SADAPU', 'MARYAM NANGO', 'TILONGKABILA', 'BUTU', 1, 'islam', '0', '', '', '0');

-- --------------------------------------------------------

--
-- Table structure for table `tabel_konsumsi`
--

CREATE TABLE `tabel_konsumsi` (
  `NIK` varchar(16) NOT NULL,
  `NAMA` varchar(50) NOT NULL,
  `BAHAN_MAKANAN` varchar(10) NOT NULL,
  `FREKUENSI_PER_MINGGU` varchar(2) NOT NULL,
  `PAKAIAN_PER_TAHUN` varchar(2) NOT NULL,
  `MAKAN_PER_HARI` varchar(2) NOT NULL,
  `BIAYA_PENGOBATAN` varchar(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tabel_konsumsi`
--

INSERT INTO `tabel_konsumsi` (`NIK`, `NAMA`, `BAHAN_MAKANAN`, `FREKUENSI_PER_MINGGU`, `PAKAIAN_PER_TAHUN`, `MAKAN_PER_HARI`, `BIAYA_PENGOBATAN`) VALUES
('1302100901880001', 'Benediktus Niko ', '1', '0', '1', '2', '0'),
('4565432123456789', 'paling baru', '1', '3', '3', '3', '1'),
('5312060804030003', 'Elias Endi', '2', '1', '1', '2', '0'),
('5312070112020001', 'Alfridus', '1', '1', '1', '2', '0'),
('5312071208990003', 'Irenius', '1', '1', '1', '2', '0'),
('5312071904010003', 'Nanda Fitriani', '1', '3', '3', '3', '1'),
('5312072307050001', 'Salesius', '1', '1', '1', '2', '0'),
('5312072307050002', 'Iren', '1', '1', '1', '1', '0'),
('5312075305820006', 'Kristoforus', '1', '2', '2', '2', '0'),
('7371114901030001', 'IZZAH FAUZIAH IRFAN', '', '', '', '', ''),
('7501190712690001', 'KARIM ADAM', '1', '0', '1', '1', '0'),
('7502012203100002', 'RAHMAT SUAIB', '', '0', '0', '0', '0'),
('7503031505690001', 'Explicabo Commodo d', '1', '0', '1', '2', '0'),
('7503031510970001', 'Adrianus Moa Dolu', 'beras', '1', '', '3', ''),
('7503035010630002', 'HAPSA ADAM', '', '', '', '', ''),
('7503035703070001', 'NIKMAWATI ADAM', '', '0', '0', '0', '0'),
('7503060111850001', 'ISMAIL DJAFAR', '1', '0', '1', '1', '0'),
('7503060510770001', 'RAMIN G LADIKU', '1', '0', '1', '2', '0'),
('7503061208170001', 'Kornelius Edo', 'beras', '1', '2', '3', '0'),
('7503061212710002', '', '', '0', '0', '0', '0'),
('7503061308840001', 'YUMAN TALANGO', '1', '1', '1', '1', '0'),
('7503061705470001', 'BAHRUDIN KARIM', '', '', '', '', ''),
('7503062306700001', 'WAHAB SUAIBA', '1', '1', '1', '2', '0'),
('750306251187002', 'ABD RAHMAN MOKO', '1', '0', '1', '2', '0'),
('7503064206670001', 'HARLIN DJAFAR', '', '', '', '', ''),
('7503065112160001', 'SYAFIRA AZ-ZAHRA DJAFAR', '', '', '', '', ''),
('7503065407900001', '', '', '0', '0', '0', '0'),
('7503065801010002', 'RISKAWATI SAMANI', '', '', '', '', ''),
('7503070907130001', 'AQILAH ADRIYANA DJAFAR', '', '', '', '', ''),
('7503075601900002', 'VENDRIYANTI USMAN', '', '', '', '', ''),
('7505020511640001', 'SONI MANYOE', '1', '1', '1', '2', '0'),
('7571030805610001', 'SARJANA MILE', '2', '0', '1', '2', '0');

-- --------------------------------------------------------

--
-- Table structure for table `tabel_pekerjaan`
--

CREATE TABLE `tabel_pekerjaan` (
  `NIK` varchar(16) NOT NULL,
  `NAMA` varchar(50) NOT NULL,
  `PEKERJAAN` varchar(30) NOT NULL,
  `PENGHASILAN_PER_BULAN` int(12) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tabel_pekerjaan`
--

INSERT INTO `tabel_pekerjaan` (`NIK`, `NAMA`, `PEKERJAAN`, `PENGHASILAN_PER_BULAN`) VALUES
('1302100901880001', 'Benediktus Niko ', 'Buruh Bangunan', 500000),
('4565432123456789', 'paling baru', 'Pengolahan/Industri', 50000000),
('5312060804030003', 'Elias Endi', 'Petani', 300000),
('5312070112020001', 'Alfridus', 'Petani', 300000),
('5312071208990003', 'Irenius', 'Petani', 400000),
('5312071904010003', 'Nanda Fitriani', 'Guru', 1000000),
('5312072307050001', 'Salesius', 'Petani', 400000),
('5312072307050002', 'Iren', 'Petani', 300000),
('5312075305820006', 'Kristoforus', 'Petani', 400000),
('7371114901030001', 'IZZAH FAUZIAH IRFAN', '--Pilih Pekerjaan--', 0),
('7501190712690001', 'KARIM ADAM', 'Buruh Tani', 500000),
('7502012203100002', 'RAHMAT SUAIB', 'TKI', 0),
('7503031505690001', 'Explicabo Commodo d', 'Pengolahan/Industri', 70),
('7503031510970001', 'Adrianus Moa Dolu', 'Petani', 500000),
('7503035010630002', 'HAPSA ADAM', 'Buruh Tani', 500000),
('7503035703070001', 'NIKMAWATI ADAM', 'Perangkat Desa', 0),
('7503060111850001', 'ISMAIL DJAFAR', 'Buruh Bangunan', 500000),
('7503060510770001', 'RAMIN G LADIKU', 'Buruh Tani', 500000),
('7503061208170001', 'Kornelius Edo', 'Tidak Bekerja', 400000),
('7503061212710002', 'GUNTUR SAMANI', 'Nelayan', 500000),
('7503061308840001', 'YUMAN TALANGO', 'Buruh Tani', 500000),
('7503061705470001', 'BAHRUDIN KARIM', 'Tidak Bekerja', 0),
('7503062306700001', 'WAHAB SUAIBA', 'Buruh Perkebunan', 500000),
('750306251187002', 'ABD RAHMAN MOKO', 'Petani', 500000),
('7503064206670001', 'HARLIN DJAFAR', 'Tidak Bekerja', 0),
('7503065112160001', 'SYAFIRA AZ-ZAHRA DJAFAR', '--Pilih Pekerjaan--', 0),
('7503065407900001', 'SELVIANA HASAN', 'Tidak Bekerja', 0),
('7503065801010002', 'RISKAWATI SAMANI', 'Tidak Bekerja', 0),
('7503070907130001', 'AQILAH ADRIYANA DJAFAR', '--Pilih Pekerjaan--', 0),
('7503075601900002', 'VENDRIYANTI USMAN', 'Buruh Tani', 500000),
('7505020511640001', 'SONI MANYOE', 'Buruh Bangunan', 400000),
('7571030805610001', 'SARJANA MILE', 'Buruh Tani', 500000);

-- --------------------------------------------------------

--
-- Table structure for table `tabel_pendidikan`
--

CREATE TABLE `tabel_pendidikan` (
  `NIK` varchar(16) NOT NULL,
  `NAMA` varchar(50) NOT NULL,
  `PENDIDIKAN_TERAKHIR` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tabel_pendidikan`
--

INSERT INTO `tabel_pendidikan` (`NIK`, `NAMA`, `PENDIDIKAN_TERAKHIR`) VALUES
('1302100901880001', 'Benediktus Niko ', 'Tidak Tamat SD'),
('4565432123456789', 'paling baru', 'S3 dan Sederajat'),
('5312060804030003', 'Elias Endi', 'Tidak Tamat SD'),
('5312070112020001', 'Alfridus', 'Tidak Tamat SD'),
('5312071208990003', 'Irenius', 'SD dan Sederajat'),
('5312071904010003', 'Nanda Fitriani', 'S1 dan Sederajat'),
('5312072307050001', 'Salesius', 'SD dan Sederajat'),
('5312072307050002', 'Iren', 'Tidak Tamat SD'),
('5312075305820006', 'Kristoforus', 'SD dan Sederajat'),
('7371114901030001', 'IZZAH FAUZIAH IRFAN', 'SMA dan Sederajat'),
('7501190712690001', 'KARIM ADAM', 'Tidak Tamat SD'),
('7502012203100002', 'RAHMAT SUAIB', 'SD dan Sederajat'),
('7503031505690001', 'Explicabo Commodo d', 'Tidak Tamat SD'),
('7503031510970001', 'Adrianus Moa Dolu', 'S1 dan Sederajat'),
('7503035010630002', 'HAPSA ADAM', 'Tidak Tamat SD'),
('7503035703070001', 'NIKMAWATI ADAM', 'SMP dan Sederajat'),
('7503060111850001', 'ISMAIL DJAFAR', 'Tidak Tamat SD'),
('7503060510770001', 'RAMIN G LADIKU', 'SMA dan Sederajat'),
('7503061208170001', 'Kornelius Edo', 'SD dan Sederajat'),
('7503061212710002', '', '--Pilih Pendidikan--'),
('7503061308840001', 'YUMAN TALANGO', 'Tidak Tamat SD'),
('7503061705470001', 'BAHRUDIN KARIM', 'Tidak Tamat SD'),
('7503062306700001', 'WAHAB SUAIBA', 'Tidak Tamat SD'),
('750306251187002', 'ABD RAHMAN MOKO', 'Tidak Tamat SD'),
('7503064206670001', 'HARLIN DJAFAR', 'Tidak Sekolah'),
('7503065112160001', 'SYAFIRA AZ-ZAHRA DJAFAR', 'Tidak Sekolah'),
('7503065407900001', '', '--Pilih Pendidikan--'),
('7503065801010002', 'RISKAWATI SAMANI', 'S1 dan Sederajat'),
('7503070907130001', 'AQILAH ADRIYANA DJAFAR', 'SD dan Sederajat'),
('7503075601900002', 'VENDRIYANTI USMAN', 'SMP dan Sederajat'),
('7505020511640001', 'SONI MANYOE', 'Tidak Tamat SD'),
('7571030805610001', 'SARJANA MILE', 'Tidak Tamat SD');

-- --------------------------------------------------------

--
-- Table structure for table `tabel_rumah`
--

CREATE TABLE `tabel_rumah` (
  `NIK` varchar(16) NOT NULL,
  `LUAS_LANTAI` int(2) NOT NULL,
  `JENIS_LANTAI` varchar(20) NOT NULL,
  `JENIS_DINDING` varchar(30) NOT NULL,
  `FASILITAS_BAB` tinyint(1) NOT NULL,
  `SUMBER_PENERANGAN` tinyint(1) NOT NULL,
  `SUMBER_AIR_MINUM` varchar(30) NOT NULL,
  `BAHAN_BAKAR_MEMASAK` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tabel_rumah`
--

INSERT INTO `tabel_rumah` (`NIK`, `LUAS_LANTAI`, `JENIS_LANTAI`, `JENIS_DINDING`, `FASILITAS_BAB`, `SUMBER_PENERANGAN`, `SUMBER_AIR_MINUM`, `BAHAN_BAKAR_MEMASAK`) VALUES
('', 0, '--Pilih Jenis Lantai', '--Pilih Jenis Dinding--', 1, 1, '--Pilih Sumber Air Minum--', '--Pilih Bahan Bakar '),
('0987654321234587', 1, 'Semen', 'Tembok Tanpa Di Plester', 0, 0, 'Air Hujan', 'Minyak Tanah'),
('1234567890987678', 1, 'Tanah', 'Kayu berkualitas rendah/Bambu', 0, 0, 'Mata air tidak terlindung', 'Kayu Bakar'),
('1302100901880001', 1, 'Bambu', 'Bambu', 0, 0, 'Sungai', 'Kayu Bakar'),
('5312060804030003', 1, 'Kayu/Papan', 'Bambu', 0, 0, 'Sungai', 'Kayu Bakar'),
('5312070112020001', 1, 'Kayu/Papan', 'Bambu', 0, 0, 'Sungai', 'Kayu Bakar'),
('5312071208990003', 1, 'Semen', 'Bambu', 0, 1, 'Sungai', 'Kayu Bakar'),
('5312071904010003', 2, 'Keramik', 'Lainnya', 1, 1, 'Air Hujan', 'Gas'),
('5312072307050001', 1, 'Kayu/Papan', 'Bambu', 0, 0, 'Air Hujan', 'Minyak Tanah'),
('5312072307050002', 1, 'Kayu/Papan', 'Bambu', 0, 0, 'Sungai', 'Kayu Bakar'),
('5312075305820006', 1, 'Semen', 'Bambu', 0, 0, 'Sungai', 'Kayu Bakar'),
('7204040405770001', 1, 'Bambu', 'Kayu berkualitas rendah/Bambu', 0, 0, 'Mata air tidak terlindung', 'Kayu Bakar'),
('7501190712690001', 1, 'Bambu', 'Kayu berkualitas rendah/Bambu', 0, 0, 'Mata air tidak terlindung', 'Kayu Bakar'),
('7503060111850001', 1, 'Kayu/Papan', 'Rumbia', 0, 0, 'Sungai', 'Kayu Bakar'),
('7503061212710002', 1, 'Kayu/Papan', 'Rumbia', 0, 0, 'Mata Air tidak Terlindung', 'Kayu Bakar'),
('7503061308840001', 1, 'Bambu', 'Kayu berkualitas rendah/Bambu', 0, 0, 'Mata air tidak terlindung', 'Kayu Bakar'),
('7503062306700001', 1, 'Bambu', 'Rumbia', 0, 0, 'Mata Air tidak Terlindung', 'Kayu Bakar'),
('750306251187002', 1, 'Kayu/Papan', 'Bambu', 0, 0, 'Air Hujan', 'Minyak Tanah'),
('7505020511640001', 1, 'Bambu', 'Rumbia', 0, 0, 'Mata Air tidak Terlindung', 'Kayu Bakar'),
('7571030805610001', 1, 'Bambu', 'Bambu', 0, 0, 'Mata Air tidak Terlindung', 'Kayu Bakar');

-- --------------------------------------------------------

--
-- Table structure for table `tabel_tabungan`
--

CREATE TABLE `tabel_tabungan` (
  `NIK` varchar(16) NOT NULL,
  `NAMA` varchar(50) NOT NULL,
  `KEPEMILIKAN_TABUNGAN` varchar(1) NOT NULL,
  `JENIS_TABUNGAN` varchar(4) NOT NULL,
  `HARGA` varchar(9) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tabel_tabungan`
--

INSERT INTO `tabel_tabungan` (`NIK`, `NAMA`, `KEPEMILIKAN_TABUNGAN`, `JENIS_TABUNGAN`, `HARGA`) VALUES
('1302100901880001', 'Benediktus Niko ', '0', '', ''),
('4565432123456789', 'paling baru', '1', '5', '100000000'),
('5312060804030003', 'Elias Endi', '0', '', ''),
('5312070112020001', 'Alfridus', '0', '', ''),
('5312071208990003', 'Irenius', '0', '', ''),
('5312071904010003', 'Nanda Fitriani', '1', '3', '900000'),
('5312072307050001', 'Salesius', '0', '', ''),
('5312072307050002', 'Iren', '0', '', ''),
('5312075305820006', 'Kristoforus', '0', '', ''),
('7371114901030001', 'IZZAH FAUZIAH IRFAN', '', '', ''),
('7501190712690001', 'KARIM ADAM', '0', '', ''),
('7502012203100002', 'RAHMAT SUAIB', '0', '', ''),
('7503031505690001', 'Explicabo Commodo d', '0', '', ''),
('7503031510970001', 'Adrianus Moa Dolu', '1', '3', '700.000'),
('7503035010630002', 'HAPSA ADAM', '', '', ''),
('7503035703070001', 'NIKMAWATI ADAM', '0', '', ''),
('7503060111850001', 'ISMAIL DJAFAR', '0', '', ''),
('7503060510770001', 'RAMIN G LADIKU', '0', '', ''),
('7503061208170001', 'Kornelius Edo', '0', '', ''),
('7503061212710002', '', '0', '', ''),
('7503061308840001', 'YUMAN TALANGO', '0', '', ''),
('7503061705470001', 'BAHRUDIN KARIM', '', '', ''),
('7503062306700001', 'WAHAB SUAIBA', '0', '', ''),
('750306251187002', 'ABD RAHMAN MOKO', '0', '', ''),
('7503064206670001', 'HARLIN DJAFAR', '', '', ''),
('7503065112160001', 'SYAFIRA AZ-ZAHRA DJAFAR', '', '', ''),
('7503065407900001', '', '0', '', ''),
('7503065801010002', 'RISKAWATI SAMANI', '', '', ''),
('7503070907130001', 'AQILAH ADRIYANA DJAFAR', '', '', ''),
('7503075601900002', 'VENDRIYANTI USMAN', '', '', ''),
('7505020511640001', 'SONI MANYOE', '0', '', ''),
('7571030805610001', 'SARJANA MILE', '0', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `username` varchar(10) NOT NULL,
  `pass` varchar(80) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `nama`, `username`, `pass`) VALUES
(2, 'Admin', 'Admin', 'abe582cfe379c07c20a85f41d73152b8');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tabel_control`
--
ALTER TABLE `tabel_control`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tabel_dusun`
--
ALTER TABLE `tabel_dusun`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tabel_kependudukan`
--
ALTER TABLE `tabel_kependudukan`
  ADD PRIMARY KEY (`NIK`);

--
-- Indexes for table `tabel_konsumsi`
--
ALTER TABLE `tabel_konsumsi`
  ADD PRIMARY KEY (`NIK`);

--
-- Indexes for table `tabel_pekerjaan`
--
ALTER TABLE `tabel_pekerjaan`
  ADD PRIMARY KEY (`NIK`);

--
-- Indexes for table `tabel_pendidikan`
--
ALTER TABLE `tabel_pendidikan`
  ADD PRIMARY KEY (`NIK`);

--
-- Indexes for table `tabel_rumah`
--
ALTER TABLE `tabel_rumah`
  ADD PRIMARY KEY (`NIK`);

--
-- Indexes for table `tabel_tabungan`
--
ALTER TABLE `tabel_tabungan`
  ADD PRIMARY KEY (`NIK`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tabel_control`
--
ALTER TABLE `tabel_control`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tabel_dusun`
--
ALTER TABLE `tabel_dusun`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
