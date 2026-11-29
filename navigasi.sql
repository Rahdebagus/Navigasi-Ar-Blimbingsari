-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:8889
-- Generation Time: May 30, 2026 at 04:51 AM
-- Server version: 8.0.40
-- PHP Version: 7.4.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `navigasi`
--

-- --------------------------------------------------------

--
-- Table structure for table `mindar_objek`
--

CREATE TABLE `mindar_objek` (
  `id` int NOT NULL,
  `nama` varchar(255) NOT NULL,
  `subjudul` varchar(255) DEFAULT NULL,
  `deskripsi` text,
  `file_3d` varchar(255) DEFAULT NULL,
  `target_index` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `objek_wisata`
--

CREATE TABLE `objek_wisata` (
  `id` int NOT NULL,
  `nama_id` varchar(255) NOT NULL,
  `nama_eng` varchar(255) NOT NULL,
  `deskripsi_id` text NOT NULL,
  `deskripsi_eng` text NOT NULL,
  `kategori` varchar(100) NOT NULL,
  `filosofi_id` text,
  `filosofi_eng` text,
  `gambar` varchar(255) DEFAULT 'default.jpg',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `model_3d` varchar(255) NOT NULL,
  `target_index` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `objek_wisata`
--

INSERT INTO `objek_wisata` (`id`, `nama_id`, `nama_eng`, `deskripsi_id`, `deskripsi_eng`, `kategori`, `filosofi_id`, `filosofi_eng`, `gambar`, `created_at`, `model_3d`, `target_index`) VALUES
(11, 'Kulkul dalam gereja GKPB PNIEL Blimbingsari', 'GKPB PNIEL Blimbingsari Church Community Service', 'Kulkul dalam gereja GKPB PNIEL Blimbingsari merupakan bangunan yang merepresentasikan lonceng pada gereja ini dengan menggunakan arsitektur tradisional Bali yang berfungsi sebagai menara lonceng/kentongan yang dibunyikan ketika waktu ibadah tiba, pengumuman orang meninggal, dan ancaman bahaya.', 'The Kulkul in the GKPB PNIEL Blimbingsari church is a building that represents the bell in this church using traditional Balinese architecture which functions as a bell tower/kentongan which is rung when it is time for worship, announcements of deaths, and threats of danger.', 'Sejarah', 'Filosofi Kulkul di Gereja GKPB Pniel Blimbingsari merupakan manifestasi nyata dari konsep inkulturasi, di mana iman Kristiani menyatu secara harmonis dengan jati diri budaya Bali. Arsitektur tradisionalnya melambangkan bahwa gereja adalah bagian integral dari kearifan lokal, sementara fungsinya sebagai penanda waktu ibadah, berita duka, maupun tanda bahaya merepresentasikan peran gereja sebagai \"Suara Gembala\" yang menuntun, melindungi, dan mempererat solidaritas kemanusiaan. Secara utuh, bangunan ini melambangkan keseimbangan hubungan vertikal antara manusia dengan Tuhan serta hubungan horisontal antar sesama, membuktikan bahwa keyakinan iman dapat tumbuh selaras tanpa meninggalkan akar tradisi luhur.', 'The Kulkul philosophy at the GKPB Pniel Blimbingsari Church is a concrete manifestation of the concept of inculturation, where Christian faith blends harmoniously with Balinese cultural identity. Its traditional architecture symbolizes the church\'s integral role in local wisdom, while its function as a marker for worship times, mourning, and warning of danger represents the church\'s role as the \"Voice of the Shepherd\" that guides, protects, and strengthens human solidarity. As a whole, this building symbolizes the balance of the vertical relationship between humans and God and the horizontal relationship between people, proving that faith can grow in harmony without abandoning its noble traditional roots.', 'a87cbbcf37302a75dedcfcefcd263573.jpeg', '2026-05-01 10:57:50', 'kulkul.glb', 3),
(12, 'Atap Betumpak', 'Betumpak Roof', 'Atap Betumpak adalah sejenis bangunan wantilan khas Bali yang menjadi sebuah bale untuk kegiatan ibadah,  kegiatan bermasyarakat, dan kegiatan adat. Atap Betumpak menjadi tempat berkumpul yang difungsikan sebagai bangunan gereja.', 'The Betumpak Roof is a type of traditional Balinese wantilan building that serves as a pavilion for worship, community gatherings, and traditional ceremonies. The Betumpak Roof serves as a gathering place and also functions as a church.', 'Sejarah', 'Filosofi Atap Betumpak pada bangunan gereja ini mengadopsi konsep Wantilan Bali yang melambangkan keterbukaan dan kesetaraan di hadapan Sang Pencipta. Struktur atap yang bertingkat atau bertumpang secara filosofis merepresentasikan proses pendakian spiritual manusia menuju titik puncak ketuhanan, sekaligus berfungsi sebagai naungan yang menyatukan fungsi religius, sosial, dan adat dalam satu atap yang sama. Dengan meniadakan dinding yang masif, Atap Betumpak ini menegaskan bahwa gereja adalah ruang publik yang inklusif, di mana semangat gotong royong masyarakat Bali menyatu dengan nilai-nilai Kristiani, menciptakan harmoni antara kearifan lokal dan ibadah yang membumi.', 'The philosophy of the Betumpak Roof in this church building adopts the Balinese Wantilan concept which symbolizes openness and equality before the Creator. The tiered or overlapping roof structure philosophically represents the process of human spiritual ascent to the pinnacle of divinity, while also functioning as a shelter that unites religious, social, and traditional functions under the same roof. By eliminating massive walls, the Betumpak Roof emphasizes that the church is an inclusive public space, where the spirit of mutual cooperation of the Balinese people blends with Christian values, creating harmony between local wisdom and down-to-earth worship.', '400e6bf80f705ed2ff66d6af966eec32.jpeg', '2026-05-01 11:04:53', 'atapbertumpak.glb', 4),
(13, 'Kori Agung', 'Kori Agung', 'Kori Agung merupakan gerbang utama yang mengadopsi arsitektur khas Bali yang dimana melambangkan batas sakral antara dunia luar dan ruang suci. Makna ini dipadukan dengan iman Kristiani sebagai tanda memasuki hadirat Tuhan dengan ukiran salib diatasnya.', 'Kori Agung is the main gate, adopting typical Balinese architecture, symbolizing the sacred boundary between the outside world and the sacred space. This meaning is combined with Christian faith, symbolizing entry into God\'s presence, with the carving of a cross above it.', 'Sejarah', 'Filosofi Kori Agung pada gerbang gereja ini merupakan simbol transisi spiritual yang memadukan konsep kesucian Bali dengan iman Kristiani. Secara mendalam, Kori Agung melambangkan ambang batas antara dunia keduniawian yang hiruk-pikuk dengan ruang sakral yang penuh ketenangan, di mana setiap jemaat diajak untuk meninggalkan beban dunia sebelum melangkah masuk. Kehadiran ukiran salib di bagian puncak memberikan makna baru bahwa akses menuju hadirat Tuhan telah terbuka lebar bagi setiap orang, sekaligus menegaskan bahwa Kristus adalah sang \"Pintu Keselamatan\". Perpaduan arsitektur megah dan simbol salib ini menciptakan filosofi penghormatan yang tinggi, di mana kemuliaan Tuhan disambut dengan martabat budaya lokal yang luhur sebagai bentuk penyerahan diri yang utuh.', 'The Kori Agung philosophy at the church gate is a symbol of spiritual transition that combines the concept of Balinese holiness with Christian faith. Deeply, Kori Agung symbolizes the threshold between the bustling world of the world and the sacred space of serenity, where each congregation is invited to leave behind the burdens of the world before stepping inside. The presence of a carved cross at the top provides a new meaning that access to God\'s presence has been opened wide for everyone, while also affirming that Christ is the \"Door of Salvation.\" The combination of magnificent architecture and the symbol of the cross creates a philosophy of high respect, where the glory of God is welcomed with the dignity of the noble local culture as a form of complete surrender.', '74c0eb8ebb727c6d12d62f74cb867474.jpeg', '2026-05-01 13:11:39', 'patungmalaikat.glb', 2),
(14, 'Patung Malaikat', 'Patung Malaikat', 'Patung malaikat merupakan simbol penjaga yang memberi peringatan bahwa saat memasuki gedung gereja, umat telah berada di tempat suci karena kehadiran Roh Allah. Bentuknya menunjukkan akulturasi budaya, yakni perpaduan antara ikon malaikat dalam tradisi Kristiani dengan unsur arca kala dari budaya Hindu Bali, sehingga melahirkan wujud patung yang khas.', 'The angel statue is a guardian symbol, reminding the congregation that upon entering a church building, they are in a sacred place, thanks to the presence of God\'s Spirit. Its form demonstrates cultural acculturation, a fusion of the angel icon from Christian tradition with elements of the Kala statue from Balinese Hindu culture, resulting in the statue\'s distinctive form.', 'Sejarah', 'Filosofi Patung Malaikat pada bangunan ini melambangkan peran sebagai penjaga pintu suci (Dwarapala) yang mengingatkan umat bahwa mereka sedang memasuki ruang hadirat Roh Kudus. Secara mendalam, wujudnya yang memadukan ikonografi malaikat Kristiani dengan estetika Arca Kala Bali mencerminkan konsep perlindungan dan penyucian, di mana segala niat buruk ditinggalkan sebelum menghadap Sang Pencipta. Akulturasi ini secara filosofis menegaskan bahwa perlindungan Tuhan bersifat universal dan hadir melalui keindahan budaya lokal, menciptakan identitas malaikat yang \"membumi\" di tanah Bali. Penempatan patung ini bukan sekadar hiasan, melainkan sebuah pesan spiritual bahwa setiap orang yang melintasinya kini berada di bawah naungan kasih Allah dalam suasana yang penuh hormat dan sakral.', 'The philosophy of the Angel Statue in this building symbolizes its role as a guardian of the sacred door (Dwarapala) who reminds the congregation that they are entering the presence of the Holy Spirit. Deeply, its form, which combines Christian angel iconography with the aesthetics of the Balinese Kala Statue, reflects the concept of protection and purification, where all bad intentions are abandoned before facing the Creator. This acculturation philosophically emphasizes that God\'s protection is universal and present through the beauty of local culture, creating an angelic identity that is \"down to earth\" in the land of Bali. The placement of this statue is not merely decorative, but rather a spiritual message that everyone who passes by is now under the protection of God\'s love in a respectful and sacred atmosphere.', '0541d4803ad695258db454fcaa3bee8d.jpeg', '2026-05-01 13:14:03', 'patungmalaikat.glb', 0),
(15, 'Ukiran Perjanjian', 'Ukiran Perjanjian', 'Ukiran Perjanjian merupakan ukiran yang menggambarkan peristiwa penting dari perkembangan gereja Bali, yaitu sejarah baptisan pertama 12 orang Bali di Tukad Yeh Poh yang dilakukan oleh para misionaris.', 'The Covenant Carving is a carving that depicts an important event in the development of the Balinese church, namely the history of the first baptism of 12 Balinese people in Tukad Yeh Poh which was carried out by missionaries.', 'Sejarah', 'Filosofi Ukiran Perjanjian ini merupakan prasasti visual yang melambangkan titik balik kelahiran iman dan identitas baru bagi masyarakat lokal tanpa mencabut akar budayanya. Secara mendalam, penggambaran baptisan 12 orang Bali di Tukad Yeh Poh mencerminkan konsep penyucian dan kelahiran kembali, di mana air sungai setempat menjadi saksi bisu bersatunya tradisi Bali dengan kasih Kristiani. Ukiran ini bukan sekadar pengingat sejarah, melainkan simbol janji setia dan keberanian para leluhur dalam menerima terang iman, sekaligus menegaskan bahwa kekristenan di Bali tumbuh dari rahim budaya dan alamnya sendiri. Dengan mengabadikan peristiwa ini dalam seni ukir, gereja menghormati warisan sejarah sebagai fondasi spiritual yang kokoh bagi generasi masa kini untuk terus melangkah dalam harmoni dan rasa syukur.', 'The philosophy of this Covenant Carving is a visual inscription that symbolizes the turning point of the birth of faith and a new identity for the local community without uprooting its culture. Deeply, the depiction of the baptism of 12 Balinese people in Tukad Yeh Poh reflects the concept of purification and rebirth, where the local river water bears silent witness to the union of Balinese tradition with Christian love. This carving is not merely a historical reminder, but a symbol of the ancestors\' promise of loyalty and courage in accepting the light of faith, while also affirming that Christianity in Bali grew from the womb of its own culture and nature. By immortalizing this event in carving, the church honors historical heritage as a solid spiritual foundation for today\'s generations to continue walking in harmony and gratitude.', '9f9ff401e3bac02d8f8b7a502991dfa4.jpeg', '2026-05-01 13:17:10', 'ukiranperjanjian.glb', 1),
(16, 'Bale Kerawitan', 'Bale Kerawitan', 'Bale Karawitan merupakan wujud akulturasi budaya yang memadukan konsep Bale Gong pada pura dengan fungsi ruang musik dalam gereja, digunakan sebagai tempat penyimpanan gamelan sekaligus ruang pengiring ibadah yang menegaskan peran sakralnya dalam mendukung kegiatan liturgi gereja.', 'Bale Karawitan is a form of cultural acculturation that combines the concept of Bale Gong in a temple with the function of a music room in a church, used as a place to store gamelan as well as a space to accompany worship, emphasizing its sacred role in supporting church liturgical activities.', 'Sejarah', 'Filosofi Bale Karawitan melambangkan harmoni bunyi dan pengabdian budaya dalam liturgi gereja, yang menyatukan fungsi Bale Gong tradisional dengan ruang pujian Kristiani. Secara mendalam, bangunan ini mencerminkan bahwa kesenian gamelan Bali bukan sekadar pelengkap estetika, melainkan instrumen sakral yang digunakan untuk memuliakan Tuhan. Kehadirannya secara filosofis menegaskan konsep bahwa \"seni adalah ibadah,\" di mana setiap dentuman suara gamelan menjadi doa yang menyatu dengan alam dan budaya lokal. Dengan menempatkan gamelan di ruang khusus ini, gereja memberikan penghormatan tinggi terhadap identitas seni Bali sebagai sarana komunikasi spiritual yang memperkaya kekhusyukan umat dalam menghadap hadirat-Nya.', 'The philosophy of Bale Karawitan symbolizes the harmony of sound and cultural devotion in church liturgy, which unites the function of the traditional Bale Gong with a space of Christian praise. Deeply, this building reflects that Balinese gamelan art is not merely an aesthetic complement, but a sacred instrument used to glorify God. Its presence philosophically affirms the concept that \"art is worship,\" where every sound of the gamelan becomes a prayer that blends with nature and local culture. By placing the gamelan in this special space, the church pays high respect to the identity of Balinese art as a means of spiritual communication that enriches the congregation\'s devotion in facing God\'s presence.', '0d3bdbf0b6b901c1ee90345e3b2ef7dd.jpeg', '2026-05-01 13:38:57', 'kerawitan.glb', 5),
(17, 'Altar Geraja', 'Altar Gereja', 'Altar Gereja merupakan pusat orientasi kegiatan ibadah, khususnya dalam penyampaian khotbah. Pada\r\nbagian Altar gereja terdapat Salib yang memiliki bentuk pada bagian kaki yang bengkok merupakan simbol salib GKPB, yang sering disebut dengan salib menari yang merepresentasikan sebagai simbol budaya Bali yang sangat aktif dan dinamis, penuh dengan tarian.', 'The church altar is the central focus of worship activities, particularly the delivery of sermons.\r\nThe church altar features a cross with curved legs, symbolizing the GKPB cross. It is often referred to as the dancing cross, representing Bali\'s vibrant and dynamic culture, full of dance.', 'Sejarah', 'Filosofi Altar dan Salib Menari di gereja ini melambangkan pusat spiritualitas yang hidup dan dinamis, di mana keagungan Tuhan bertemu dengan jiwa seni masyarakat Bali. Altar sebagai pusat orientasi ibadah mencerminkan takhta kemuliaan Allah, namun kehadiran Salib Menari dengan bentuk kaki yang meliuk memberikan makna filosofis bahwa iman Kristiani di Bali tidaklah kaku, melainkan penuh dengan kegembiraan, energi, dan gerak kehidupan yang luwes. Bentuk salib yang seolah menari ini merepresentasikan budaya Bali yang ekspresif, di mana setiap napas kehidupan dan kesenian—seperti tarian—dipersembahkan kembali sebagai bentuk puji-pujian yang aktif kepada Sang Pencipta. Secara utuh, altar ini mengajarkan bahwa ibadah adalah sebuah perayaan iman yang menyatu dengan ritme budaya lokal yang dinamis dan penuh suka cita.', 'The philosophy of the Altar and the Dancing Cross in this church symbolizes a vibrant and dynamic spiritual center, where the majesty of God meets the artistic spirit of the Balinese people. The altar, as the center of worship, reflects the throne of God\'s glory, but the presence of the Dancing Cross with its curved legs conveys the philosophical meaning that Christian faith in Bali is not rigid, but rather filled with joy, energy, and the fluid movement of life. The dancing form of the cross represents the expressive Balinese culture, where every breath of life and art—such as dance—is offered back as an active form of praise to the Creator. As a whole, this altar teaches that worship is a celebration of faith that blends with the dynamic and joyful rhythms of local culture.', 'ddd579482585d8aee798d0b6be9251bb.jpeg', '2026-05-01 13:40:32', 'patungmalaikat.glb', 6);

-- --------------------------------------------------------

--
-- Table structure for table `rules_wisata`
--

CREATE TABLE `rules_wisata` (
  `id` int NOT NULL,
  `judul_id` varchar(255) NOT NULL,
  `judul_eng` varchar(255) NOT NULL,
  `deskripsi_id` text NOT NULL,
  `deskripsi_eng` text NOT NULL,
  `tipe` enum('do','dont') NOT NULL DEFAULT 'do',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `rute_navigasi`
--

CREATE TABLE `rute_navigasi` (
  `id` int NOT NULL,
  `titik_awal` int DEFAULT NULL,
  `tujuan` int DEFAULT NULL,
  `urutan` int NOT NULL,
  `pos_y` float DEFAULT '-1.5',
  `rotasi_y` int DEFAULT '0',
  `keterangan` text,
  `lat` double NOT NULL,
  `lng` double NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rute_navigasi`
--

INSERT INTO `rute_navigasi` (`id`, `titik_awal`, `tujuan`, `urutan`, `pos_y`, `rotasi_y`, `keterangan`, `lat`, `lng`) VALUES
(10, 11, 15, 1, -1.5, 0, 'rute kulkul dalam gereja menuju ke ukiran perjanjian', -8.23764, 114.5187287),
(11, 12, 15, 1, -1.5, 0, 'Atap pertumpan menuju ukiran perjanjian', -8.23764, 114.5187287),
(12, 13, 15, 1, -1.5, 0, 'Kori Agung menuju ke Ukiran perjanjian', -8.23764, 114.5187287),
(13, 14, 15, 1, -1.5, 0, 'Patung malaikat menuju ke Ukiran perjanjian', -8.23764, 114.5187287),
(14, 16, 15, 1, -1.5, 0, 'Bale Kerawitan menujur ke ukiran perjanjian', -8.23764, 114.5187287),
(15, 17, 15, 1, -1.5, 0, 'Altak gereja menuju ke Ukiran Perjanjian', -8.6394735, 115.2389967),
(16, 12, 11, 1, -1.5, 0, 'Atap Bertumpan menujur ke kulkul ', -8.2375445, 114.5189158),
(17, 13, 11, 1, -1.5, 0, 'Kori Agung menuju ke kulkul', -8.2375445, 114.5189158),
(18, 14, 11, 1, -1.5, 0, 'Patung Malaikat menujur ke kulkul', -8.2375445, 114.5189158),
(19, 15, 11, 1, -1.5, 0, 'Ukira perjanjian menujur kekulkul', -8.2375445, 114.5189158),
(20, 16, 11, 1, -1.5, 0, 'Bale kerawitan menuju ke kulkul', -8.2375445, 114.5189158),
(21, 17, 11, 1, -1.5, 0, 'Altar gereja menuju ke kulkul', -8.6394735, 115.2389967),
(22, 11, 14, 1, -1.5, 0, 'kulkul menuju patung malaikat', -8.2374973, 114.5188333),
(23, 12, 14, 1, -1.5, 0, 'Atap bertumpan menuju patung malaikat', -8.2374973, 114.5188333),
(24, 13, 14, 1, -1.5, 0, 'Kori agung menuju patung malaikat', -8.2374973, 114.5188333),
(25, 15, 14, 1, -1.5, 0, 'Ukiran perjanjian menuju ke patung malaikat', -8.2374973, 114.5188333),
(26, 16, 14, 1, -1.5, 0, 'Bale kerawitan menuju ke patung malaikat', -8.2374973, 114.5188333),
(27, 17, 14, 1, -1.5, 0, 'Altar gereja menuju ke patung malaikat', -8.2374973, 114.5188333),
(28, 11, 13, 1, -1.5, 0, 'kulkuk menuju ke kori agung', -8.2374973, 114.5188333),
(29, 12, 13, 1, -1.5, 0, 'Atap betumpak menuju ke kori agung', -8.2374973, 114.5188333),
(30, 14, 13, 1, -1.5, 0, 'Patung malaikat menuju ke kori agung', -8.2374973, 114.5188333),
(31, 15, 13, 1, -1.5, 0, 'Ukiran perjanjian menuju ke kori agung', -8.2374973, 114.5188333),
(32, 16, 13, 1, -1.5, 0, 'Bale kerawitan menuju kekori agung', -8.2374973, 114.5188333),
(33, 17, 13, 1, -1.5, 0, 'Altar gereja menuju ke kori agung', -8.2374973, 114.5188333),
(34, 11, 12, 1, -1.5, 0, 'kulkuk menuju ke atap betumpak', -8.2374363, 114.5188018),
(35, 13, 12, 1, -1.5, 0, 'Kori agung menuju ke atap betumpak', -8.2374363, 114.5188018),
(36, 14, 12, 1, -1.5, 0, 'Patung malaikat menujur ke atap berumpak', -8.2374363, 114.5188018),
(37, 15, 12, 1, -1.5, 0, 'Ukiran perjanjian menujur ke atap betumpak', -8.2374363, 114.5188018),
(38, 16, 12, 1, -1.5, 0, 'Bale kerawitan menujur ke atap betumpak', -8.2374363, 114.5188018),
(39, 17, 12, 1, -1.5, 0, 'altar gereja menuju ke atap betumpak', -8.2374363, 114.5188018),
(40, 11, 16, 1, -1.5, 0, 'kulkul menujur ke bale kerawitan', -8.2373676, 114.5186905),
(41, 12, 16, 1, -1.5, 0, 'atap betujpak menuju ke bale kerawitan', -8.2373676, 114.5186905),
(42, 13, 16, 1, -1.5, 0, 'Kori agung menuju ke bale kerawitan', -8.2373676, 114.5186905),
(43, 14, 16, 1, -1.5, 0, 'Patung malaikat menuju ke bale kerawitan', -8.2373676, 114.5186905),
(44, 15, 16, 1, -1.5, 0, 'Ukiran perjanjian menuju ke bale kerawitan', -8.2373676, 114.5186905),
(45, 17, 16, 1, -1.5, 0, 'Altar geraja menuju ke bale kerawitan', -8.6394735, 115.2389967),
(46, 11, 17, 1, -1.5, 0, 'Kulkul menuju ke altar gereja', -8.2372412, 114.518824),
(47, 12, 17, 1, -1.5, 0, 'Atap betumpak menuju ke altar gereja', -8.2372412, 114.518824),
(48, 13, 17, 1, -1.5, 0, 'Kori Agung menuju ke Altar Gereja', -8.2372412, 114.518824),
(49, 14, 17, 1, -1.5, 0, 'Patung malaikat menuju ke Altar Gereja', -8.2372412, 114.518824),
(50, 15, 17, 1, -1.5, 0, 'Ukiran perjanjian menuju ke altar gereja', -8.2372412, 114.518824),
(51, 16, 17, 1, -1.5, 0, 'Bale Kerawitan menuju ke Altar Gereja', -8.2372412, 114.518824);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `mindar_objek`
--
ALTER TABLE `mindar_objek`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `objek_wisata`
--
ALTER TABLE `objek_wisata`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `rules_wisata`
--
ALTER TABLE `rules_wisata`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `rute_navigasi`
--
ALTER TABLE `rute_navigasi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_titik_awal` (`titik_awal`),
  ADD KEY `fk_tujuan` (`tujuan`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `mindar_objek`
--
ALTER TABLE `mindar_objek`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `objek_wisata`
--
ALTER TABLE `objek_wisata`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `rules_wisata`
--
ALTER TABLE `rules_wisata`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `rute_navigasi`
--
ALTER TABLE `rute_navigasi`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `rute_navigasi`
--
ALTER TABLE `rute_navigasi`
  ADD CONSTRAINT `fk_titik_awal` FOREIGN KEY (`titik_awal`) REFERENCES `objek_wisata` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_tujuan` FOREIGN KEY (`tujuan`) REFERENCES `objek_wisata` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
