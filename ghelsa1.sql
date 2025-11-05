-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 25, 2024 at 09:40 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.0.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ghelsa`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `admin_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`admin_id`, `username`, `email`, `password_hash`, `created_at`) VALUES
(1, 'adm1n', 'egha@gmail.com', '$2y$10$MTnZORX7JhGM0h829zdNBePd6PKHbyXLMNIh31S579fXxWJuz62Cy', '2024-11-22 08:22:18'),
(2, 'admin', 'opq@gmail.com', '$2y$10$pSgSWFMdcwaeKL8dHJHefO56mkO6LAlSc1FbxWBdCdqAMRFLwUlHO', '2024-11-25 06:39:18'),
(3, 'admin2', '2admin@gmail.com', '$2y$10$thJ3Ti5woenKe3YIsTsKS.7VQNLN.82GhyiG8bxL/I9/zcdbxaQga', '2024-11-25 06:40:37'),
(4, 'admin3', 'admin3@gmail.com', '$2y$10$wt6JIr1y3WM71ez5ZJeLyergKFeoEiBiB8Tbfl7i1ekWResOY.sQy', '2024-11-25 07:56:29'),
(6, 'admin4', 'admin4@gmail.com', '$2y$10$G/JnU1BA6qezeGx3uGmWquwI1huyQIMmjV1ObrYCpccN86nIpBmNK', '2024-11-25 08:01:29');

-- --------------------------------------------------------

--
-- Table structure for table `places`
--

CREATE TABLE `places` (
  `place_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `latitude` decimal(10,8) NOT NULL,
  `longitude` decimal(11,8) NOT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `places`
--

INSERT INTO `places` (`place_id`, `name`, `description`, `location`, `latitude`, `longitude`, `photo`, `created_at`) VALUES
(4, 'Taman Celosia', 'Taman Bunga Celosia merupakan destinasi wisata di lereng kaki gunung Ungaran, Bandungan Kabupaten Semarang. Pemandangan sekitar khas pegunungan, ditambah dengan iklim yang sejuk membuat wisatawan berkunjung ke Taman Bunga Celosia.', 'Beroken, Candi, Bandungan, Kabupaten Semarang, Jawa Tengah 50614', -7.22505341, 110.34610432, 'https://nagantour.com/wp-content/uploads/2023/10/Taman-Bunga-Celosia.webp', '2024-11-23 16:56:04'),
(5, 'Muncul', 'Muncul merupakan wisata air legendaris yang menawarkan pengalaman berenang yang unik dengan air yang jernih langsung dari sumber mata air.', 'Jl. Raya Muncul, Ambarawa-Salatiga, Rowoganjar, Rowoboni, Kec. Banyubiru, Kabupaten Semarang, Jawa Tengah 50664', -7.32816546, 110.44432386, 'https://apiapiks.fitlifemy.com/getimage/userdestinasi/CAERUL_API_817115083925031264900.jpg', '2024-11-24 11:36:38'),
(7, 'Saloka', 'Saloka Theme Park adalah taman rekreasi terbesar di Jawa Tengah yang memiliki 5 zona berbeda dengan atraksi dan wahana yang cocok untuk segala usia. Taman rekreasi ini berlokasi di Semarang dengan pemandangan indah pegunungan.', 'Jl. Fatmawati No.154, Gumuksari, Lopait, Kec. Tuntang, Semarang, Jawa Tengah 50773', -7.28065108, 110.45907696, 'https://awsimages.detik.net.id/community/media/visual/2019/06/22/0d893196-a40a-489a-b206-26407b341146_43.jpeg?w=600&q=90', '2024-11-24 20:59:45'),
(8, 'Candi Gedongsongo', 'Candi Gedong Songo adalah nama sebuah kompleks bangunan candi peninggalan budaya Hindu yang terletak di desa Candi, Kecamatan Bandungan, Kabupaten Semarang, Jawa Tengah, Indonesia tepatnya di lereng Gunung Ungaran. Di kompleks candi ini terdapat sembilan buah candi.', 'Jl. Ke Candi Gedong Songo, Krajan, Banyukuning, Bandungan, Kabupaten Semarang, Jawa Tengah 50614', -7.20979722, 110.34207607, 'https://warakngendog.com/wp-content/uploads/2023/04/candi-gedong-songo-semarang.jpg', '2024-11-25 06:37:59'),
(9, 'Umbul Sidomukti', 'Kawasan Wisata Umbul Sidomukti merupakan obyek wisata alam pegunungan yang terletak di Desa Sidomukti Jimbaran, Kecamatan Bandungan, Kabupaten Semarang, Jawa Tengah. Umbul Sidomukti berada di lereng Gunung Ungaran dengan ketinggian 1200 mdpl yang menjadikan hawa dingin dan udara sangat menyegarkan. Ikon wisata ini terletak pada kolam renang dari mata air alami yang airnya din', 'Alamat: Umbul Sidomukti, Manggung, Jimbaran, Bandungan, Kabupaten Semarang, Jawa Tengah 50661', -7.19438804, 110.37335830, 'https://umbulsidomukti.com/wp-content/uploads/2023/03/TRA11.jpg', '2024-11-25 06:48:18'),
(10, 'Senjoyo', 'Umbul Senjoyo berada di ketinggian 650 mdpl, tentu dapat dipastikan kalau hawa disekitar wisata sangat tepat dijadikan lokasi relaksasi pikiran dari kesibukan bekerja dari kawasan perkotaan. Terlebih lagi hawa sekitar sangat sejuk begitu terasa banget khas pegunungan.', 'Cebongan, Tegalwaton, Kec. Tengaran, Kabupaten Semarang, Jawa Tengah 50775', -7.37268501, 110.52656567, 'https://images.solopos.com/2022/03/Umbul-Senjoyo-Salatiga.jpg', '2024-11-25 06:52:29'),
(11, 'Pinea Forest Mangli', 'Pinea Forest Mangli merupakan hamparan hutan pinus seluas 41 hektare. Saat masuk ke kawasan hutan tersebut, pengunjung akan langsung disajikan hamparan tanaman pinus yang masing-masing menjulang tinggi dengan daun yang rimbun.', 'Grabag Ngablak, Mangli, Girirejo, Kec. Ngablak, Kabupaten Magelang, Jawa Tengah 56194', -7.39798105, 110.36421365, 'https://magelangekspres.disway.id/upload/56eedf4f17edf1ac17e0c9765b0da5ae.jpg', '2024-11-25 07:42:44'),
(12, 'Taman Nasional Gunung Merbabu ', 'Taman Nasional Gunung Merbabu (TNGMb) merupakan taman nasional yang mencakup kawasan hutan di Gunung Merbabu. Secara administratif, taman nasional ini termasuk ke dalam wilayah 3 (tiga) kabupaten yaitu Kabupaten Boyolali, Kabupaten Magelang, dan Kabupaten Semarang, provinsi Jawa Tengah.', 'Area Kebun/Hutan, Banyuroto, Boyolali, Magelang Regency, Central Java 56481', -7.45387000, 110.43819000, 'https://ik.imagekit.io/tvlk/blog/2021/02/Merbabu-shutterstock_1261521160.jpg?tr=dpr-2,w-675', '2024-11-25 07:46:12');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `review_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `place_id` int(11) NOT NULL,
  `rating` tinyint(4) DEFAULT NULL CHECK (`rating` between 1 and 5),
  `comment` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`review_id`, `user_id`, `place_id`, `rating`, `comment`, `created_at`) VALUES
(4, 1, 5, 5, 'sejuk banget!!!!!', '2024-11-25 05:37:38'),
(5, 1, 10, 4, 'wiw', '2024-11-25 07:38:13');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `photo_profile` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `email`, `password_hash`, `photo_profile`, `created_at`) VALUES
(1, 'user', 'zzz@gmail.com', '$2y$10$70Vr6t4n0y4u8DTcxpdZi.CanrCZL.tJBd80dZ7MgaCk8qF4CIxRW', NULL, '2024-11-22 08:35:54'),
(2, 'user2', 'iiii@gmail.com', '$2y$10$NgCvW3xzXyQMA.3GTtsLauIO6Izv/mf68HPeVB7dUGDNOa1g5XdG.', NULL, '2024-11-25 06:29:01'),
(4, 'user3', 'user3@gmail.com', '$2y$10$KTmjdqtYq2IGVKMrnF7UcuWrBzPwtvXTwwIRXRvAlxUcC2vhaCUju', NULL, '2024-11-25 07:52:16'),
(5, 'user4', 'user4@gmail.com', '$2y$10$xvOJ4nIClROeC6kEOCQkHe.2viyF76bgmIt2fMt4mr5i/UpxSDHjq', NULL, '2024-11-25 08:02:35');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`admin_id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `places`
--
ALTER TABLE `places`
  ADD PRIMARY KEY (`place_id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`review_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `place_id` (`place_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `places`
--
ALTER TABLE `places`
  MODIFY `place_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `review_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`place_id`) REFERENCES `places` (`place_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
