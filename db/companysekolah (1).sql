-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 01, 2025 at 02:30 PM
-- Server version: 8.4.3
-- PHP Version: 8.3.16

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `companysekolah`
--

-- --------------------------------------------------------

--
-- Table structure for table `abouts`
--

CREATE TABLE `abouts` (
  `id` bigint NOT NULL,
  `school_name` varchar(255) NOT NULL,
  `school_logo` text NOT NULL,
  `school_banner` varchar(200) NOT NULL,
  `school_tagline` varchar(255) NOT NULL,
  `school_description` text NOT NULL,
  `since` date NOT NULL,
  `alamat` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `abouts`
--

INSERT INTO `abouts` (`id`, `school_name`, `school_logo`, `school_banner`, `school_tagline`, `school_description`, `since`, `alamat`) VALUES
(3, 'SMK Negeri 1 Sanden.', '6895ab5f87b72_logo.png', '6895ab5f89cf6_banner.png', '\"SMK Negeri 1 Sanden, jaya sepanjang masa!\"', 'SMK Negeri 1 Sanden adalah sekolah menengah kejuruan yang berkomitmen mencetak lulusan berkompeten, berkarakter, dan siap bersaing di dunia kerja maupun melanjutkan pendidikan. Terletak di lingkungan yang kondusif, SMK Negeri 1 Sanden memiliki fasilitas pembelajaran yang memadai, tenaga pendidik profesional, serta program keahlian yang relevan dengan kebutuhan industri.\r\n\r\nDengan mengedepankan pendidikan berbasis kompetensi, pembentukan karakter, dan penguasaan teknologi, SMK Negeri 1 Sanden menjadi wadah bagi generasi muda untuk mengembangkan potensi, kreativitas, dan keterampilan. Didukung oleh semangat “Jaya-jaya-jaya sepanjang masa,” sekolah ini terus berinovasi demi mencetak sumber daya manusia unggul untuk masa depan bangsa.', '2004-05-04', 'Jl. Samas No.KM, RW.11, Ngemplak, Srigading, Kec. Sanden, Kabupaten Bantul, Daerah Istimewa Yogyakarta.');

-- --------------------------------------------------------

--
-- Table structure for table `achievements`
--

CREATE TABLE `achievements` (
  `id` bigint NOT NULL,
  `image` varchar(200) NOT NULL,
  `title` varchar(200) NOT NULL,
  `description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `achievements`
--

INSERT INTO `achievements` (`id`, `image`, `title`, `description`) VALUES
(4, '1755245000.png', 'Pengamanan Penyerahan Kembali Taruna Taruni SMKN 1 Sanden Kepada Orang Tua', 'Bhabinkamtibmas Desa Srigading Polsek Sanden AiptuTaryadi mewakili Kapolsek Sanden menghadiri giat Penyerahan Kembali Taruna Taruni SMK Negeri 1 Sanden Kelas XII kepada orang tua / wali murid masing - masing. Kegiatan dilaksanakan di Aula sekolah setempat, Senin pagi (07/05/2018) mulai jam 08.00 WIB'),
(7, '1755244869.png', 'Lomba kompetensi siswa lks', 'Prestasi Siswa SMK N 1 Sanden di Lomba Kompetensi Siswa (LKS)\r\nSalah satu siswa berprestasi SMK Negeri 1 Sanden berhasil meraih Juara 3 dalam ajang Lomba Kompetensi Siswa (LKS) tingkat Bantul/DIY. Lomba ini merupakan ajang bergengsi bagi siswa SMK untuk mengasah dan menguji keterampilan sesuai bidang keahlian masing-masing.\r\n\r\nDalam kompetisi tersebut, peserta dari SMK N 1 Sanden menunjukkan kemampuan luar biasa, mulai dari ketelitian, kreativitas, hingga penguasaan materi sesuai standar industri. Prestasi ini menjadi bukti nyata kualitas pembelajaran di SMK N 1 Sanden yang mampu mencetak generasi muda terampil dan berdaya saing.\r\n\r\nKeberhasilan meraih Juara 3 ini diharapkan menjadi motivasi bagi seluruh siswa untuk terus mengembangkan potensi, berprestasi di bidangnya, dan membawa nama baik sekolah di tingkat yang lebih tinggi.'),
(8, '1755247674.png', 'Lolos seleksi Atlet Pekan Olahraga Pelajar Nasional', 'Ridwan Khoiri, siswa kelas XII TKR 2 SMK Negeri 1 Sanden, berhasil lolos seleksi sebagai atlet cabang olahraga dayung mewakili DIY pada Pekan Olahraga Pelajar Nasional (POPNAS) XVII. Prestasi ini menjadi kebanggaan sekolah, sekaligus motivasi untuk terus berlatih demi meraih hasil terbaik di ajang nasional.');

-- --------------------------------------------------------

--
-- Table structure for table `announcements`
--

CREATE TABLE `announcements` (
  `id` bigint NOT NULL,
  `announcements_title` varchar(255) NOT NULL,
  `announcements_image` text NOT NULL,
  `announcements_description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `announcements`
--

INSERT INTO `announcements` (`id`, `announcements_title`, `announcements_image`, `announcements_description`) VALUES
(4, 'PENGUMUMAN KELULUSAN SISWA', '1755247820.png', 'Pengumuman Kelulusan Siswa Kelas XII SMK Negeri 1 Sanden\r\nPengumuman kelulusan akan dilaksanakan pada Senin, 5 Mei 2025. Siswa tidak perlu datang ke sekolah dan diimbau untuk tidak merayakan kelulusan secara berlebihan seperti konvoi atau aksi corat-coret yang dapat mengganggu ketertiban. Selain itu, siswa diminta menjaga seragam sekolah tetap rapi tanpa coretan sebagai bentuk kedisiplinan dan tanggung jawab.');

-- --------------------------------------------------------

--
-- Table structure for table `blogs`
--

CREATE TABLE `blogs` (
  `id` bigint NOT NULL,
  `image` varchar(200) NOT NULL,
  `title` varchar(200) NOT NULL,
  `content` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `blogs`
--

INSERT INTO `blogs` (`id`, `image`, `title`, `content`) VALUES
(9, '1755247024.png', 'Lomba Cipta Karya Puisi', 'Dalam rangka menyemarakkan, memeriahkan dan mengisi kemerdekaan Republik Indonesia ke 78, maka Perpustakaan Samudera Ilmu SMK Negeri 1 Sanden mengadakn lomba cipta karya puisi. Lomba ini diikuti oleh perwakilan siswa seluruh kelas. Dari seluruh kelas yang ada akhirnya muncul pemenang lomba, yakni juara 1 2 dan 3 antara lain sebagai berikut:\r\n\r\nJuara 1. Reni Nur Hanifah (XI TKR 1) puisi berjudul \" Tumpah Darah Indonesia\"\r\n\r\nJuara 2. Salsabila (XI APHPI) puisi berjudul \"Merah Putih Indonesiaku\"\r\n\r\nJuara 3. Syach Jehan (XI RPL) puisi berjudul \"Taruna\"\r\n\r\nSelamat kepada pemenang lomba, terus berkarya dan semoga dapat menginspirasi teman temannya.'),
(10, '1755247086.png', 'Lomba Cerkak Dalam Rangka Pendampingan Literasi', 'Dalam rangka menumbuhkan budaya literasi pada peserta didik maka Perpustakaan Samudera Ilmu SMK Negeri 1 Sanden mengadakan Lomba Cerkak (cerita pendek). Peserta lomba cerkak ini adalah per kelas, dimana perkelas mewakilkan satu siswa untuk maju lomba tersebut. peserta terbaik akan menjadi pemenang dalam lomba cerkak tersebut. lomba cerkak Samudera Ilmu SMKN 1 Sanden berhasil dimenangkan oleh siswi kelas XI TKR 1 atas nama Reni Nur Hanifah dengan judul cerkak \"Pengetan Dinten Kamardikan\"'),
(11, '1755247149.png', 'Seleksi PT. JIAEC Dalam Rangka Seleksi Kerja di Perusahaan Jepang', 'Hari ini Kamis 9 Februari 2023 telah dilaksanakan seleksi untuk kesempatan bekerja di Jepang yang dilaksanakan oleh PT. JIAEC. Kegiatan seleksi tersebut dilaksanakan di SMK Negeri 1 Sanden dan diikuti oleh siswa siswi kelas XII SMK Negeri 1 Sanden. Kegiatan ini rutin dilaksanakan guna merekrut tenaga kerja yang akan bekerja ditempatkan di perusahaan - perusahaan yang ada di Jepang. PT. JIAEC  merupakan mitra kami sejak tahun 2014 khususnya untuk membuka kesempatan para siswa dan alumni untuk bekerja di Jepang. Sampai saat ini telah banyak alumni dari kami yang telah bekerja di Jepang salah satunya melalui seleksi yang dilaksanakan oleh PT. JIAEC seperti hari ini.\r\n\r\nSelanjutnya kami mengucapkan terimakasih kepada PT. JIAEC yang masih memberikan kepercayaan kepada kami SMK Negeri 1 Sanden serta memberikan kesempatan pada siswa siswi kami untuk meraih cita-citanya.');

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `id` int NOT NULL,
  `img` varchar(100) NOT NULL,
  `contact` varchar(100) NOT NULL,
  `link_url` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `contacts`
--

INSERT INTO `contacts` (`id`, `img`, `contact`, `link_url`) VALUES
(5, '1755058873.png', 'Web resmi SMK N 1 Sanden', 'https://smkn1sanden.sch.id/');

-- --------------------------------------------------------

--
-- Table structure for table `galleries`
--

CREATE TABLE `galleries` (
  `id` bigint NOT NULL,
  `image` varchar(200) NOT NULL,
  `description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `galleries`
--

INSERT INTO `galleries` (`id`, `image`, `description`) VALUES
(8, '1755245998.png', 'Pembaretan SMK Negeri 1 Sanden di Desa Wisata Srikeminut, Sriharjo, Imogiri, Bantul\r\nKegiatan pembaretan ini menjadi momen bersejarah bagi siswa baru SMK Negeri 1 Sanden sebagai tanda resmi bergabung dalam keluarga besar sekolah. Bertempat di Desa Wisata Srikeminut, Sriharjo, Imogiri, Bantul, acara berlangsung khidmat sekaligus penuh kekompakan. Suasana alam pedesaan yang asri memberikan nuansa hangat dan kebersamaan, diiringi rangkaian kegiatan kebugaran, pembinaan karakter, serta penanaman nilai disiplin dan solidaritas. Momen puncak pembaretan meneguhkan semangat siswa untuk siap menghadapi perjalanan pendidikan di SMK dengan tanggung jawab dan dedikasi.'),
(9, '1755246111.png', 'Dasar pengembangan sekolah SMK N 1 Sanden adalah sebuah pondasi awal pembangunan fisik dan non fiksik yang berkembang di sekolah kami. Adapun dasar pengembangan tersebut tertuang  dalam sebuah visi yang dilaksanakan dengan misi dengan target sasaran mutu yang terus berlanjut untuk memenuhi Visi Misi serta Tujuan kami.');

-- --------------------------------------------------------

--
-- Table structure for table `headmasters`
--

CREATE TABLE `headmasters` (
  `id` bigint NOT NULL,
  `headmaster_name` varchar(255) NOT NULL,
  `headmaster_photo` text NOT NULL,
  `headmaster_description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `headmasters`
--

INSERT INTO `headmasters` (`id`, `headmaster_name`, `headmaster_photo`, `headmaster_description`) VALUES
(3, 'Sutapa, S.Pd', '1756087848.png', 'Assalamu’alaikum warahmatullahi wabarakatuh,\r\n\r\nYang saya hormati Bapak/Ibu guru dan karyawan SMK Negeri 1 Sanden,\r\nYang saya banggakan anak-anakku siswa-siswi SMK Negeri 1 Sanden,\r\nSerta seluruh hadirin yang saya muliakan.\r\n\r\nPuji syukur marilah kita panjatkan ke hadirat Allah SWT, Tuhan Yang Maha Esa, karena atas rahmat dan karunia-Nya kita dapat berkumpul dalam keadaan sehat wal’afiat.\r\n\r\nBapak/Ibu serta anak-anakku yang saya banggakan,\r\nPada kesempatan ini izinkan saya, Sutapa, S.Pd., menyampaikan rasa syukur dan kebanggaan atas amanah yang diberikan kepada saya untuk memimpin SMK Negeri 1 Sanden. Per tanggal 28 Desember 2023, saya resmi dilantik menjadi Kepala Sekolah di SMK Negeri 1 Sanden, setelah sebelumnya mengabdi selama 20 tahun di SMK Negeri 1 Pundong sebagai guru angkatan pertama, wakil kepala sekolah bidang kesiswaan, hingga akhirnya dipercaya menjadi kepala sekolah.\r\n\r\nTentu amanah ini adalah tanggung jawab besar yang harus saya jalankan dengan sebaik-baiknya. Saya percaya bahwa dengan kebersamaan, kerja sama, dan kekompakan antara guru, karyawan, siswa, serta seluruh warga sekolah, SMK Negeri 1 Sanden dapat semakin maju dan berprestasi, baik di bidang akademik, keterampilan, maupun pengembangan karakter.\r\n\r\nAnak-anakku yang saya cintai,\r\nKalian adalah generasi penerus bangsa, generasi emas yang kelak akan menentukan masa depan negeri ini. Oleh karena itu, manfaatkanlah waktu belajar di sekolah ini dengan sebaik-baiknya. Disiplin, kerja keras, dan semangat pantang menyerah adalah kunci kesuksesan. Saya bersama seluruh guru dan tenaga kependidikan siap mendampingi kalian untuk meraih cita-cita.\r\n\r\nBapak/Ibu yang saya hormati,\r\nMari bersama-sama kita terus membangun budaya sekolah yang positif, menjunjung tinggi kejujuran, kedisiplinan, serta semangat kebersamaan. Dengan sinergi dan kolaborasi yang baik, saya yakin SMK Negeri 1 Sanden akan mampu mencetak lulusan yang unggul, kompeten, serta siap bersaing di dunia kerja maupun melanjutkan ke jenjang pendidikan yang lebih tinggi.\r\n\r\nAkhir kata, saya mohon doa restu serta dukungan dari semua pihak agar saya dapat menjalankan tugas ini dengan amanah, ikhlas, dan penuh tanggung jawab. Semoga Allah SWT senantiasa memberikan rahmat dan bimbingan kepada kita semua.\r\n\r\nWassalamu’alaikum warahmatullahi wabarakatuh.');

-- --------------------------------------------------------

--
-- Table structure for table `majors`
--

CREATE TABLE `majors` (
  `id` bigint NOT NULL,
  `majors_name` varchar(255) NOT NULL,
  `majors_image` text NOT NULL,
  `majors_description` text NOT NULL,
  `head` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `majors`
--

INSERT INTO `majors` (`id`, `majors_name`, `majors_image`, `majors_description`, `head`) VALUES
(1, 'NKPI', '1755242437.png', 'Jurusan Nautika Kapal Penangkap Ikan (NKPI)\r\nJurusan NKPI mempersiapkan peserta didik menjadi tenaga ahli di bidang nautika perikanan, khususnya pengoperasian kapal penangkap ikan secara profesional dan sesuai standar keselamatan kerja di laut.\r\n\r\nSiswa dibekali keterampilan dalam navigasi, pengoperasian alat tangkap, pengelolaan kapal, serta pengetahuan kelautan dan perikanan. Pembelajaran dilaksanakan secara teori di kelas, praktik di bengkel, simulator, dan praktik langsung di kapal.\r\n\r\nKompetensi yang dipelajari antara lain:\r\n\r\n●Navigasi dan peta laut\r\n\r\n●Pengoperasian alat penangkap ikan\r\n\r\n●Keselamatan kerja dan penanggulangan keadaan darurat di kapal\r\n\r\n●Manajemen awak kapal dan operasional pelayaran\r\n\r\n●Pemeliharaan peralatan dan fasilitas penangkapan\r\n\r\n●Peraturan pelayaran dan kelautan\r\n\r\nPeluang kerja lulusan NKPI:\r\n\r\n●Perwira atau awak kapal penangkap ikan\r\n\r\n●Industri perikanan tangkap\r\n\r\n●Perusahaan pelayaran dan perkapalan\r\n\r\n●Petugas di pelabuhan perikanan\r\n\r\n●Wirausaha di bidang perikanan tangkap\r\n\r\nJurusan NKPI mencetak lulusan yang siap bekerja di kapal perikanan skala nasional maupun internasional, dengan keterampilan yang sesuai kebutuhan industri dan kemampuan menjelajah laut secara profesional.', 'MUH. Setyawan, S.PI'),
(3, 'APHPI', '1755243943.png', 'Jurusan Agribisnis Pengolahan Hasil Pertanian dan Perikanan (APHPI)\r\nJurusan APHPI mempelajari cara mengolah hasil pertanian dan perikanan menjadi produk yang memiliki nilai tambah dan daya saing tinggi. Siswa dibekali keterampilan dalam pengolahan pangan, pengemasan, pengawetan, dan manajemen usaha di bidang agribisnis.\r\n\r\nPembelajaran menggabungkan teori dan praktik, mulai dari pengolahan bahan baku menjadi produk olahan seperti makanan, minuman, atau produk turunan lainnya, hingga strategi pemasaran dan kewirausahaan.\r\n\r\nKompetensi yang dipelajari antara lain:\r\n\r\n●Teknik pengolahan hasil pertanian dan perikanan\r\n\r\n●Teknologi pengemasan dan pengawetan pangan\r\n\r\n●Manajemen mutu dan keamanan pangan\r\n\r\n●Kewirausahaan dan pemasaran produk\r\n\r\n●Pengelolaan usaha agribisnis\r\n\r\nPeluang kerja lulusan APHPI:\r\n\r\n●Industri pengolahan pangan\r\n\r\n●Usaha mikro, kecil, dan menengah (UMKM)\r\n\r\n●Perusahaan agribisnis dan perikanan\r\n\r\n●Laboratorium pengujian mutu pangan\r\n\r\n●Wirausaha di bidang olahan pertanian dan perikanan\r\n\r\nDengan jurusan APHPI, lulusan diharapkan menjadi tenaga kerja terampil yang siap bersaing di dunia industri maupun menjadi wirausaha mandiri.', 'Wiwik Widyastuti'),
(5, 'RPL', '1755242891.png', 'Jurusan Rekayasa Perangkat Lunak (RPL)\r\nJurusan RPL mempelajari perancangan, pengembangan, dan pemeliharaan perangkat lunak untuk berbagai kebutuhan, mulai dari aplikasi desktop, web, hingga mobile. Siswa dilatih menjadi programmer, analis sistem, dan pengembang aplikasi yang kompeten, kreatif, dan siap menghadapi perkembangan teknologi.\r\n\r\nPembelajaran di RPL menggabungkan teori dan praktik, mulai dari logika pemrograman, desain antarmuka, hingga implementasi dan pengujian aplikasi, disertai penanaman etika profesi di dunia IT.\r\n\r\nKompetensi yang dipelajari antara lain:\r\n\r\n●Pemrograman berbagai bahasa (Java, Python, PHP, JavaScript, dsb.)\r\n\r\n●Desain dan pengembangan aplikasi berbasis web, desktop, dan mobile\r\n\r\n●Basis data dan manajemen data\r\n\r\n●Analisis dan perancangan sistem informasi\r\n\r\n●Pengujian dan pemeliharaan perangkat lunak\r\n\r\n●Kewirausahaan di bidang teknologi\r\n\r\nPeluang kerja lulusan RPL:\r\n\r\n●Programmer / Software Developer\r\n\r\n●Web Developer / Mobile App Developer\r\n\r\n●Database Administrator\r\n\r\n●System Analyst\r\n\r\n●IT Support\r\n\r\nWirausaha di bidang teknologi informasi\r\n\r\nJurusan RPL membekali siswa dengan keterampilan yang relevan dengan era digital, sehingga siap bersaing di dunia industri maupun menciptakan peluang kerja sendiri.', 'Bukhori S S.KOM M.M'),
(6, 'TKR', '1755243156.png', 'Jurusan Teknik Kendaraan Ringan Otomotif (TKR)\r\nJurusan TKR mempelajari teknologi, perawatan, dan perbaikan kendaraan bermotor roda empat atau lebih. Siswa dibekali keterampilan dalam mendiagnosis kerusakan, melakukan servis, hingga perbaikan sistem mesin, kelistrikan, dan rangka kendaraan sesuai standar industri otomotif.\r\n\r\nPembelajaran dilaksanakan melalui teori di kelas, praktik di bengkel sekolah, serta magang di industri otomotif, sehingga lulusan memiliki kemampuan kerja nyata di lapangan.\r\n\r\nKompetensi yang dipelajari antara lain:\r\n\r\n●Perawatan dan perbaikan mesin kendaraan ringan\r\n\r\n●Sistem pemindah tenaga dan chasis\r\n\r\n●Sistem kelistrikan dan elektronik kendaraan\r\n\r\n●Teknologi injeksi dan sistem kontrol modern\r\n\r\n●Penggunaan peralatan bengkel sesuai standar\r\n\r\n●Keselamatan kerja di bidang otomotif\r\n\r\nPeluang kerja lulusan TKR:\r\n\r\n●Mekanik atau teknisi bengkel resmi dan umum\r\n\r\n●Teknisi di perusahaan otomotif\r\n\r\n●Service advisor atau parts officer\r\n\r\n●Industri perakitan kendaraan\r\n\r\n●Wirausaha bengkel atau jasa perawatan kendaraan\r\n\r\nJurusan TKR mencetak tenaga kerja terampil yang siap bekerja di industri otomotif modern maupun membuka usaha mandiri di bidang perawatan kendaraan.', 'Jajuli PS. M pd'),
(7, 'TPBO', '1755243559.png', 'Jurusan Teknik dan Bisnis Sepeda Motor (TPBO)\r\nJurusan TPBO mempelajari teknologi, perawatan, perbaikan, dan manajemen bisnis di bidang sepeda motor. Siswa dilatih menjadi tenaga terampil yang mampu mendiagnosis kerusakan, melakukan servis, serta mengelola usaha bengkel sepeda motor sesuai standar industri otomotif modern.\r\n\r\nPembelajaran dilakukan melalui teori, praktik di bengkel sekolah, dan magang di dealer/bengkel resmi, sehingga lulusan memiliki keterampilan teknis sekaligus jiwa wirausaha.\r\n\r\nKompetensi yang dipelajari antara lain:\r\n\r\n●Perawatan dan perbaikan mesin sepeda motor\r\n\r\n●Sistem kelistrikan dan injeksi bahan bakar\r\n\r\n●Perbaikan rangka dan chasis\r\n\r\n●Penggunaan alat ukur dan peralatan bengkel\r\n\r\n●Manajemen dan pemasaran usaha bengkel\r\n\r\n●Keselamatan kerja di bidang otomotif\r\n\r\nPeluang kerja lulusan TPBO:\r\n\r\n●Mekanik atau teknisi sepeda motor\r\n\r\n●Teknisi di bengkel resmi atau perusahaan otomotif\r\n\r\n●Service advisor atau parts officer\r\n\r\n●Instruktur pelatihan teknis otomotif\r\n\r\n●Wirausaha bengkel sepeda motor atau toko sparepart\r\n\r\nJurusan TPBO mencetak lulusan yang siap bersaing di dunia industri sepeda motor maupun menjadi pengusaha mandiri di bidang perbengkelan.', 'Solihin S PD'),
(8, 'TKPI', '1755243779.png', 'Jurusan Teknika Kapal Penangkap Ikan (TKPI)\r\nJurusan TKPI mempelajari teknik pengoperasian dan perawatan mesin kapal penangkap ikan, agar kapal dapat berlayar dengan aman, efisien, dan sesuai standar kelautan. Siswa dilatih untuk menguasai sistem mesin induk, mesin bantu, instalasi kelistrikan kapal, serta prosedur keselamatan kerja di laut.\r\n\r\nPembelajaran dilakukan melalui teori di kelas, praktik di bengkel teknik kapal, simulator, hingga praktik berlayar langsung di kapal perikanan.\r\n\r\nKompetensi yang dipelajari antara lain:\r\n\r\n●Perawatan dan perbaikan mesin induk kapal\r\n\r\n●Sistem pendingin, pelumasan, dan bahan bakar kapal\r\n\r\n●Instalasi kelistrikan dan permesinan bantu\r\n\r\n●Keselamatan kerja dan penanggulangan keadaan darurat di laut\r\n\r\n●Pemeliharaan lambung dan peralatan kapal\r\n\r\n●Peraturan teknis pelayaran dan perikanan\r\n\r\nPeluang kerja lulusan TKPI:\r\n\r\n●Masinis kapal penangkap ikan\r\n\r\n●Teknisi mesin di industri perikanan dan pelayaran\r\n\r\n●Petugas di galangan kapal\r\n\r\n●Operator permesinan laut\r\n\r\n●Wirausaha di bidang jasa permesinan dan perbengkelan kapal\r\n\r\nJurusan TKPI mencetak tenaga kerja terampil yang siap bekerja di kapal perikanan skala nasional maupun internasional, dengan keterampilan teknis yang sesuai kebutuhan industri kelautan.', 'Indah susanti, S E'),
(9, 'APAT', '1755243934.png', 'Jurusan Agribisnis Perikanan Air Tawar (APAT)\r\nJurusan APAT mempelajari teknik budidaya, pengelolaan, dan pemasaran hasil perikanan air tawar secara modern dan berkelanjutan. Siswa dibekali keterampilan mulai dari pembenihan, pembesaran, pengolahan hasil, hingga strategi pemasaran produk perikanan.\r\n\r\nPembelajaran dilakukan melalui teori di kelas, praktik di kolam budidaya, laboratorium, hingga magang di unit usaha perikanan, sehingga lulusan menguasai keterampilan teknis sekaligus manajemen usaha.\r\n\r\nKompetensi yang dipelajari antara lain:\r\n\r\n●Pembenihan dan pembesaran ikan air tawar\r\n\r\n●Pengelolaan kualitas air dan pakan\r\n\r\n●Pengendalian hama dan penyakit ikan\r\n\r\n●Pengolahan dan pengemasan hasil perikanan\r\n\r\n●Manajemen dan pemasaran usaha perikanan\r\n\r\n●Teknologi budidaya ramah lingkungan\r\n\r\nPeluang kerja lulusan APAT:\r\n\r\n●Pembudidaya ikan air tawar\r\n\r\n●Teknisi budidaya di perusahaan perikanan\r\n\r\n●Penyuluh perikanan\r\n\r\n●Pengolah dan pemasar hasil perikanan\r\n\r\n●Wirausaha di bidang budidaya dan pengolahan ikan\r\n\r\nJurusan APAT mencetak lulusan yang siap bekerja di sektor perikanan air tawar atau membangun usaha mandiri, dengan keterampilan yang relevan dan berorientasi pada keberlanjutan lingkungan.', 'Sutrisna S P');

-- --------------------------------------------------------

--
-- Table structure for table `message`
--

CREATE TABLE `message` (
  `id` bigint NOT NULL,
  `name` varchar(200) NOT NULL,
  `email` varchar(200) NOT NULL,
  `message` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `message`
--

INSERT INTO `message` (`id`, `name`, `email`, `message`) VALUES
(2, 'aku', 'halo@gm.cm', 'hahaha'),
(3, 'aku admin', 'AKUADMIN@GMAIL.COM', 'sadedsfgvhbjnkl;'),
(4, 'aku admin', 'AKUADMIN@GMAIL.COM', 'sasasasasa'),
(5, 'aku admin', 'AKUADMIN@GMAIL.COM', 'sasasasa'),
(6, 'Bapak Hartono', 'ada@gm.cm', 'tes');

-- --------------------------------------------------------

--
-- Table structure for table `social_media`
--

CREATE TABLE `social_media` (
  `id` bigint NOT NULL,
  `icon` varchar(200) NOT NULL,
  `title` varchar(200) NOT NULL,
  `link_url` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `social_media`
--

INSERT INTO `social_media` (`id`, `icon`, `title`, `link_url`) VALUES
(8, '1755747704.png', 'Instagram', 'https://instagram.com/smkn1sanden'),
(9, '1755747781.png', 'Facebook', 'https://facebook.com/smkn1sanden'),
(10, '1755747837.png', 'Youtube', 'https://youtube.com/smkn1sanden'),
(11, '1755747924.png', 'Web resmi', 'https://smkn1sanden.sch.id');

-- --------------------------------------------------------

--
-- Table structure for table `teachers`
--

CREATE TABLE `teachers` (
  `id` bigint NOT NULL,
  `teachers_name` varchar(255) NOT NULL,
  `teachers_photo` text NOT NULL,
  `teachers_major` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `teachers`
--

INSERT INTO `teachers` (`id`, `teachers_name`, `teachers_photo`, `teachers_major`) VALUES
(5, 'Hendratmoko, S.Pd.Si.', '1756087022.png', '	Rekayasa Perangkat Lunak - Fisika'),
(8, 'Bapak Roji, S.Pd.', '1756087069.png', 'Kedisipilan'),
(9, 'Suka Hariyana, S.Pd.', '1756087113.png', 'Sejarah'),
(10, 'Eko Prasetyo Hadi, S.Pi., M.Si', '1756087162.png', '	Produktif NKPI'),
(11, 'Farida Nur Rahmawati, S.Pd.', '1756087199.png', 'Matematika'),
(12, 'Yunita Maharani, S.Pd.', '1756087303.png', 'Bahasa Indonesia'),
(13, 'Sri Suciati, M.Pd.', '1756087346.png', 'Kimia'),
(14, 'Aburiyati, S.Pd.', '1756087396.png', 'Pendidikan Bahasa Inggris');

-- --------------------------------------------------------

--
-- Table structure for table `testimonials`
--

CREATE TABLE `testimonials` (
  `id` bigint NOT NULL,
  `image` varchar(255) NOT NULL,
  `name` varchar(200) NOT NULL,
  `status` varchar(200) NOT NULL,
  `message` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `testimonials`
--

INSERT INTO `testimonials` (`id`, `image`, `name`, `status`, `message`) VALUES
(13, '1755266876.png', 'Rizky Adi Pratama', 'Nahkoda Kapal Perikanan di PT Samudera Nusantara', 'Belajar di NKPI mengajarkan saya disiplin, tanggung jawab, dan keahlian navigasi yang sekarang menjadi bekal utama di dunia kerja. Laut bukan hanya pekerjaan, tapi rumah kedua.'),
(14, '1755266914.png', 'Fajar Nugraha', 'Chief Engineer Kapal Ikan di Jepang', 'TKPI membuat saya paham betul seluk-beluk mesin kapal. Ilmu yang saya pelajari di sekolah langsung terpakai di lapangan.'),
(15, '1755266951.png', 'Siti Khadijah', 'Quality Control di Perusahaan Ekspor Hasil Laut', 'Di APHPI saya belajar mengolah dan menjaga kualitas hasil laut. Sekarang saya bisa memastikan produk perikanan Indonesia layak bersaing di pasar internasional.'),
(16, '1755266995.png', 'Ahmad Fauzi', 'Pemilik Usaha Budidaya Ikan Lele dan Nila', 'Ilmu APAT membuat saya berani buka usaha sendiri. Dari pembenihan hingga pemasaran, semua saya kuasai berkat pelajaran di sekolah'),
(17, '1755267044.png', 'Bagas Wibowo', 'Mekanik di Dealer Resmi Toyota', 'TKR memberi saya keterampilan praktis memperbaiki mobil. Sekarang saya bekerja sesuai passion dan punya penghasilan tetap.'),
(18, '1755267158.png', 'Putri Ayu Lestari', 'Web Developer', 'Belajar coding di RPL membuka banyak peluang. Sekarang saya bisa membuat aplikasi yang digunakan banyak orang'),
(19, '1755491108.png', 'Ibu Sulastri', 'Wali Murid Andi Prasetyo', 'Anak saya banyak berkembang setelah bersekolah di SMK N 1 Sanden, khususnya di jurusan RPL. Tidak hanya belajar teori, tetapi juga praktik langsung yang membuatnya siap menghadapi dunia kerja'),
(20, '1755491182.png', 'Bapak Hartono', 'Wali Murid Indah Sari', 'Sekolah ini mampu mencetak siswa yang disiplin dan bertanggung jawab. Jurusan NKPI benar-benar melatih anak saya untuk terampil dan percaya diri.'),
(21, '1755491220.png', 'Ibu Ratna Wulandari', 'Wali Murid Bagus Setiawan', 'Kami sangat bangga anak kami bersekolah di sini. Jurusan TKPI membekali anak dengan ilmu dan keterampilan yang bermanfaat untuk masa depan.'),
(22, '1755491254.png', 'Bapak Sugeng', 'Wali Murid Iqbal Ramadhan', 'SMK N 1 Sanden mendidik anak-anak dengan baik, terutama di jurusan APHPI. Anak saya semakin mandiri dan memiliki keahlian yang bisa langsung digunakan di dunia industri.'),
(23, '1755491294.png', 'Ibu Lestari', 'Wali Murid Dwi Lestari', 'Lingkungan sekolah yang kondusif membuat anak betah belajar. Jurusan APAT membentuk karakter anak saya menjadi lebih tekun dan teliti.'),
(24, '1755491320.png', 'Bapak Sutrisno', 'Wali Murid Nuraini Fitri', 'Kami sangat mendukung program sekolah yang memberikan banyak praktik nyata. Anak saya di TPBO semakin terampil dan siap bersaing.'),
(25, '1755491348.png', 'Ibu Sri Wahyuni', 'Wali Murid Rian Saputra', 'Jurusan TKR di SMK N 1 Sanden benar-benar memberikan bekal keterampilan otomotif yang sangat berguna. Anak saya semakin bersemangat belajar.');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`) VALUES
(6, 'faiq', 'faiq@gm.cm', '$2y$10$lEkDWODRn4QKQdtcnIKjWub4z/5Eq9oX0UljFuXMbAQV2xFUxCO1q'),
(7, 'AKU ADMIN KAU MEMBER', 'AKUADMIN@GMAIL.COM', '$2y$10$/.rsFsvMNZqPnkVUeFG5bu3IaUhqxvAQ1AAWYstsz0nZIDzwylIY.');

-- --------------------------------------------------------

--
-- Table structure for table `visi_missions`
--

CREATE TABLE `visi_missions` (
  `id` bigint NOT NULL,
  `category` enum('visi','misi') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `text` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `visi_missions`
--

INSERT INTO `visi_missions` (`id`, `category`, `text`) VALUES
(18, 'visi', 'Terwujudnya sekolah yang berkualitas menghasilkan lulusan beriman, taqwa, berakhlaq mulia, berbudaya, unggul, tangguh, professional, bersertifikat standar Nasional dan Internasional'),
(23, 'misi', '●Melaksanakan pendidikan sesuai dengan Standar Nasional Pendidikan SNP.\r\n●Melaksanakan Pendidikan bidan kemaritiman sesuai standar STCW-IMO\r\n●Melaksanakan pembelajaran yang berbasis sains, teknologi dan budaya.\r\n●Mengimplementasikan iman, taqwa dan nilai-nilai karakter, budaya dalam kehidupan sehari-hari.\r\n●Menyelenggarakan pendidikan pelatihan bersertifikasi Nasional dan Internasional, menumbuhkan sikap profesional dalam keunggulan berprestasi dan bekerja.\r\n●Menerapkan pola pembinaan mental kedisiplinan untuk memiliki ketangguhan fisik dan mental untuk bekerja');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `abouts`
--
ALTER TABLE `abouts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `achievements`
--
ALTER TABLE `achievements`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `announcements`
--
ALTER TABLE `announcements`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `blogs`
--
ALTER TABLE `blogs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `galleries`
--
ALTER TABLE `galleries`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `headmasters`
--
ALTER TABLE `headmasters`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `majors`
--
ALTER TABLE `majors`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `message`
--
ALTER TABLE `message`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `social_media`
--
ALTER TABLE `social_media`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `teachers`
--
ALTER TABLE `teachers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `testimonials`
--
ALTER TABLE `testimonials`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `visi_missions`
--
ALTER TABLE `visi_missions`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `abouts`
--
ALTER TABLE `abouts`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `achievements`
--
ALTER TABLE `achievements`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `announcements`
--
ALTER TABLE `announcements`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `blogs`
--
ALTER TABLE `blogs`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `galleries`
--
ALTER TABLE `galleries`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `headmasters`
--
ALTER TABLE `headmasters`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `majors`
--
ALTER TABLE `majors`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `message`
--
ALTER TABLE `message`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `social_media`
--
ALTER TABLE `social_media`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `teachers`
--
ALTER TABLE `teachers`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `testimonials`
--
ALTER TABLE `testimonials`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `visi_missions`
--
ALTER TABLE `visi_missions`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
