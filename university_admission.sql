-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 19 Bulan Mei 2026 pada 06.20
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `university_admission`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `applicants`
--

CREATE TABLE `applicants` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `nisn` varchar(30) DEFAULT NULL,
  `school_origin` varchar(100) DEFAULT NULL,
  `major` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `status` enum('pending','review','exam','passed','failed','re-registration') DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `applicants`
--

INSERT INTO `applicants` (`id`, `user_id`, `nisn`, `school_origin`, `major`, `phone`, `address`, `photo`, `status`) VALUES
(1, 1, '2488010053', 'MAS Al-fatah Temboro', 'Informatika', '081249040161', 'Majalengka, Sumberjaya, Panjalin Kidul, ', 'bunnyes.jpg', 'passed'),
(2, 1, '', '', '', '', '', '', 'pending'),
(3, 1, '2488010053', 'MAS Al-fatah Temboro', 'Informatika', '081249040161', 'Majalengka', 'Immanuel_Kant.htm', 'pending'),
(4, 1, '2488010053', 'MAS Al-fatah Temboro', 'Informatika', '081249040161', 'Majalengka', 'bunnyes.jpg', 'pending'),
(5, 1, '2488010053', 'MAS Al-fatah Temboro', 'Informatika', '081249040161', 'Majalengka', 'cb9f20ae8e23a0352bd0db792507acab.jpg', 'pending'),
(6, 1, '2488010053', 'MAS Al-fatah Temboro', 'Informatika', '081249040161', 'Majalengka', 'cb9f20ae8e23a0352bd0db792507acab.jpg', 'pending'),
(7, 1, '2488010055', 'dani', 'BKI', '081249040162', 'Purwakarta', 'cb9f20ae8e23a0352bd0db792507acab.jpg', 'pending'),
(8, 1, '2488010055', 'dani', 'BKI', '081249040162', 'Purwakarta', 'cb9f20ae8e23a0352bd0db792507acab.jpg', 'pending'),
(9, 1, '2488010055', 'dani', 'BKI', '081249040162', 'Purwakarta', 'cb9f20ae8e23a0352bd0db792507acab.jpg', 'pending'),
(10, 1, '2488010055', 'majasem', 'BKI', '081249040162', 'Purwakarta', 'Immanuel_Kant.htm', 'pending'),
(11, 1, '2488010055', 'majasem', 'BKI', '081249040162', 'purwakarrta', 'WhatsApp Image 2026-05-19 at 06.52.05.jpeg', 'pending'),
(12, 1, '2488010055', 'majasem', 'BKI', '081249040162', 'purwakarrta', 'WhatsApp Image 2026-05-19 at 06.52.05.jpeg', 'pending'),
(13, 1, '2488010055', 'majasem', 'BKI', '081249040162', 'purwakarta', 'WhatsApp Image 2026-05-13 at 15.59.08.jpeg', 'pending');

-- --------------------------------------------------------

--
-- Struktur dari tabel `documents`
--

CREATE TABLE `documents` (
  `id` int(11) NOT NULL,
  `applicant_id` int(11) DEFAULT NULL,
  `document_name` varchar(100) DEFAULT NULL,
  `file_path` varchar(255) DEFAULT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `documents`
--

INSERT INTO `documents` (`id`, `applicant_id`, `document_name`, `file_path`, `status`) VALUES
(1, 1, 'pendaftaran.docx', 'pendaftaran.docx', 'approved'),
(2, 1, 'Proposal_KIST_JempolBarokah.docx', 'Proposal_KIST_JempolBarokah.docx', 'pending'),
(3, 1, 'pendaftaran.docx', 'pendaftaran.docx', 'pending'),
(4, 1, 'generate_laporan.docx', 'generate_laporan.docx', 'pending'),
(5, 1, 'generate_laporan.docx', 'generate_laporan.docx', 'pending');

-- --------------------------------------------------------

--
-- Struktur dari tabel `exams`
--

CREATE TABLE `exams` (
  `id` int(11) NOT NULL,
  `title` varchar(100) DEFAULT NULL,
  `exam_date` date DEFAULT NULL,
  `exam_time` time DEFAULT NULL,
  `location` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `ospek`
--

CREATE TABLE `ospek` (
  `id` int(11) NOT NULL,
  `title` varchar(100) DEFAULT NULL,
  `ospek_date` date DEFAULT NULL,
  `ospek_time` time DEFAULT NULL,
  `location` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `ospek`
--

INSERT INTO `ospek` (`id`, `title`, `ospek_date`, `ospek_time`, `location`, `description`) VALUES
(1, 'kaka', '2026-05-01', '00:00:00', 'majalengka', 'kenapa nyak\r\n');

-- --------------------------------------------------------

--
-- Struktur dari tabel `payments`
--

CREATE TABLE `payments` (
  `id` int(11) NOT NULL,
  `applicant_id` int(11) DEFAULT NULL,
  `amount` decimal(10,2) DEFAULT NULL,
  `payment_proof` varchar(255) DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `payments`
--

INSERT INTO `payments` (`id`, `applicant_id`, `amount`, `payment_proof`, `status`) VALUES
(1, 1, NULL, 'cb9f20ae8e23a0352bd0db792507acab.jpg', 'approved'),
(2, 1, NULL, 'cb9f20ae8e23a0352bd0db792507acab.jpg', 'approved');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `fullname` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` enum('admin','student') DEFAULT 'student',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `fullname`, `email`, `password`, `role`, `created_at`) VALUES
(1, 'Muhamad Zaki ', 'Zaki@gmail.com', '$2y$10$NVDmlygVN//zSAVyqgQFuO2OVrqI3zKRaIItf2SKlxFywoanZWtbm', 'student', '2026-05-19 01:58:16'),
(2, NULL, 'admin@gmail.com', 'e10adc3949ba59abbe56e057f20f883e', 'admin', '2026-05-19 02:35:31');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `applicants`
--
ALTER TABLE `applicants`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeks untuk tabel `documents`
--
ALTER TABLE `documents`
  ADD PRIMARY KEY (`id`),
  ADD KEY `applicant_id` (`applicant_id`);

--
-- Indeks untuk tabel `exams`
--
ALTER TABLE `exams`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `ospek`
--
ALTER TABLE `ospek`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `applicant_id` (`applicant_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `applicants`
--
ALTER TABLE `applicants`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT untuk tabel `documents`
--
ALTER TABLE `documents`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `exams`
--
ALTER TABLE `exams`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `ospek`
--
ALTER TABLE `ospek`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `applicants`
--
ALTER TABLE `applicants`
  ADD CONSTRAINT `applicants_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Ketidakleluasaan untuk tabel `documents`
--
ALTER TABLE `documents`
  ADD CONSTRAINT `documents_ibfk_1` FOREIGN KEY (`applicant_id`) REFERENCES `applicants` (`id`);

--
-- Ketidakleluasaan untuk tabel `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`applicant_id`) REFERENCES `applicants` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
