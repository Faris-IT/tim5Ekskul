CREATE DATABASE IF NOT EXISTS `db_team5_ekskul`
  CHARACTER SET utf8mb4 
  COLLATE utf8mb4_general_ci;

USE `db_team5_ekskul`;

CREATE TABLE IF NOT EXISTS `siswa` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `nis` VARCHAR(20) NOT NULL,
  `name` VARCHAR(100) NOT NULL,
  `kelas` VARCHAR(20) DEFAULT NULL,
  `tanggal_lahir` DATE DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY `unik_nis` (`nis`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `ekstrakurikuler` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `description` TEXT DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `pendaftaran` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `siswa_id` INT UNSIGNED NOT NULL,
  `ekskul_id` INT UNSIGNED NOT NULL,
  `alasan` TEXT NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,

  UNIQUE KEY `uniq_siswa_ekskul` (`siswa_id`, `ekskul_id`),

  CONSTRAINT `fk_pendaftaran_siswa`
    FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE,

  CONSTRAINT `fk_pendaftaran_ekskul`
    FOREIGN KEY (`ekskul_id`) REFERENCES `ekstrakurikuler` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `admin` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `ekstrakurikuler` (`name`, `description`) VALUES
('Basket', 'Kegiatan olahraga basket'),
('Futsal', 'Kegiatan futsal sekolah'),
('Rohis', 'Rohani Islam'),
('Desain', 'Desain grafis dan multimedia'),
('Pramuka', 'Kegiatan pramuka sekolah');

INSERT INTO `admin` (`username`, `password`)
VALUES ('admin', 'admin123');