CREATE DATABASE IF NOT EXISTS `app_bukutamu` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `app_bukutamu`;

CREATE TABLE IF NOT EXISTS `buku_tamu` (
  `id_tamu` varchar(5) NOT NULL,
  `tanggal` date NOT NULL,
  `nama_tamu` varchar(255) NOT NULL,
  `alamat` text NOT NULL,
  `no_hp` varchar(13) NOT NULL,
  `bertemu` varchar(255) NOT NULL,
  `kepentingan` varchar(255) NOT NULL,
  `gambar` varchar(255) NOT NULL DEFAULT '',
  PRIMARY KEY (`id_tamu`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `users` (
  `id_user` varchar(5) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `user_role` enum('admin','operator') NOT NULL,
  PRIMARY KEY (`id_user`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Akun bawaan untuk login awal (password: admin123 dan operator123)
INSERT IGNORE INTO `users` (`id_user`, `username`, `password`, `user_role`) VALUES
('usr01', 'admin', '$2y$10$lPPQ4tOkPvLwQXTkjZUUyOElFedMK3P.DOV7MsmCNH/.U7zH/uPIu', 'admin'),
('usr02', 'operator', '$2y$10$FfCZdWTqtNN5E1uS//KpKeagWpgPhHc0ansu4JXpBG0f1UXfEti5u', 'operator');
