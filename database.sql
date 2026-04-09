-- Database Schema for Perpustakaan System
-- Generated: 2026-02-27

-- Create database if not exists
CREATE DATABASE IF NOT EXISTS `perpustakaan` DEFAULT CHARACTER SET utf8 COLLATE utf8_general_ci;

USE `perpustakaan`;

-- Users table
CREATE TABLE IF NOT EXISTS `users` (
    `id_user` INT AUTO_INCREMENT PRIMARY KEY,
    `nama` VARCHAR(255) NOT NULL,
    `username` VARCHAR(50) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `role` ENUM('admin','user','superadmin') NOT NULL DEFAULT 'user',
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- Books table
CREATE TABLE IF NOT EXISTS `buku` (
    `id_buku` INT AUTO_INCREMENT PRIMARY KEY,
    `judul` VARCHAR(255) NOT NULL,
    `deskripsi` TEXT NULL,
    `pengarang` VARCHAR(255) NOT NULL,
    `penerbit` VARCHAR(255) NULL,
    `tahun_terbit` INT NULL,
    `stok` INT DEFAULT 0,
    `gambar` VARCHAR(255) DEFAULT 'default.jpg',
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_judul` (`judul`),
    INDEX `idx_pengarang` (`pengarang`),
    INDEX `idx_penerbit` (`penerbit`),
    INDEX `idx_tahun_terbit` (`tahun_terbit`),
    INDEX `idx_stok` (`stok`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- Book metadata table
CREATE TABLE IF NOT EXISTS `buku_meta` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `id_buku` INT NOT NULL UNIQUE,
    `isbn` VARCHAR(32) NULL,
    `pdf_url` VARCHAR(255) NULL,
    `segera_hadir` TINYINT(1) DEFAULT 0,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`id_buku`) REFERENCES `buku`(`id_buku`) ON DELETE CASCADE,
    INDEX `idx_isbn` (`isbn`),
    INDEX `idx_segera_hadir` (`segera_hadir`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- Favorites table
CREATE TABLE IF NOT EXISTS `favorites` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `id_user` INT NOT NULL,
    `id_buku` INT NOT NULL,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`id_user`) REFERENCES `users`(`id_user`) ON DELETE CASCADE,
    FOREIGN KEY (`id_buku`) REFERENCES `buku`(`id_buku`) ON DELETE CASCADE,
    UNIQUE KEY `unique_favorite` (`id_user`, `id_buku`),
    INDEX `idx_id_user` (`id_user`),
    INDEX `idx_id_buku` (`id_buku`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- Peminjaman (Loans) table
CREATE TABLE IF NOT EXISTS `peminjaman` (
    `id_peminjaman` INT AUTO_INCREMENT PRIMARY KEY,
    `id_user` INT NOT NULL,
    `id_buku` INT NOT NULL,
    `tanggal_pinjam` DATE NOT NULL,
    `jam_pinjam` TIME NULL,
    `tanggal_kembali` DATE NULL,
    `jam_kembali` TIME NULL,
    `status_pengembalian` ENUM('dipinjam','dikembalikan') DEFAULT 'dipinjam',
    `status_pengembalian` ENUM('dipinjam','dikembalikan') DEFAULT 'dipinjam',
    `denda` DECIMAL(10,2) DEFAULT 0.00,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`id_user`) REFERENCES `users`(`id_user`) ON DELETE CASCADE,
    FOREIGN KEY (`id_buku`) REFERENCES `buku`(`id_buku`) ON DELETE CASCADE,
    INDEX `idx_id_user` (`id_user`),
    INDEX `idx_id_buku` (`id_buku`),
    INDEX `idx_tanggal_pinjam` (`tanggal_pinjam`),
    INDEX `idx_status` (`status_pengembalian`, `status_pengembalian`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- Ratings table
CREATE TABLE IF NOT EXISTS `rating` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `id_user` INT NOT NULL,
    `id_buku` INT NOT NULL,
    `rating` TINYINT(1) NOT NULL CHECK (`rating` BETWEEN 1 AND 5),
    `ulasan` TEXT NULL,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`id_user`) REFERENCES `users`(`id_user`) ON DELETE CASCADE,
    FOREIGN KEY (`id_buku`) REFERENCES `buku`(`id_buku`) ON DELETE CASCADE,
    UNIQUE KEY `unique_rating` (`id_user`, `id_buku`),
    INDEX `idx_id_user` (`id_user`),
    INDEX `idx_id_buku` (`id_buku`),
    INDEX `idx_rating` (`rating`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- Subscriptions table
CREATE TABLE IF NOT EXISTS `subscription` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `id_user` INT NOT NULL,
    `id_buku` INT NOT NULL,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`id_user`) REFERENCES `users`(`id_user`) ON DELETE CASCADE,
    FOREIGN KEY (`id_buku`) REFERENCES `buku`(`id_buku`) ON DELETE CASCADE,
    UNIQUE KEY `unique_subscription` (`id_user`, `id_buku`),
    INDEX `idx_id_user` (`id_user`),
    INDEX `idx_id_buku` (`id_buku`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- Notifications table
CREATE TABLE IF NOT EXISTS `notifications` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `id_user` INT NOT NULL,
    `message` TEXT NOT NULL,
    `link` VARCHAR(255) NULL,
    `is_read` TINYINT(1) DEFAULT 0,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`id_user`) REFERENCES `users`(`id_user`) ON DELETE CASCADE,
    INDEX `idx_id_user` (`id_user`),
    INDEX `idx_is_read` (`is_read`),
    INDEX `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- Search logs table
CREATE TABLE IF NOT EXISTS `search_logs` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `id_user` INT NOT NULL,
    `query` VARCHAR(255) NOT NULL,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`id_user`) REFERENCES `users`(`id_user`) ON DELETE CASCADE,
    INDEX `idx_id_user` (`id_user`),
    INDEX `idx_query` (`query`),
    INDEX `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- Insert default admin user (password: admin123)
INSERT INTO `users` (`nama`, `username`, `password`, `role`) VALUES 
('Administrator', 'admin', '21232f297a57a5a7431894a', 'superadmin'),
('Admin User', 'user', '21232f297a57a5a7431894a', 'admin');

-- Insert sample books
INSERT INTO `buku` (`judul`, `deskripsi`, `pengarang`, `penerbit`, `tahun_terbit`, `stok`) VALUES
('Laskar Pelangi', 'Novel klasik Indonesia yang menceritakan perjuangan hidup dan matang antara dua keluarga besar, yaitu keluarga Dulima dan keluarga Pusaka.', 'Pramoedya Ananta Toer', 'Balai Pustaka', 1925, 5),
('Sang Pemudi', 'Novel yang ditulis oleh Pramoedya Ananta Toer pada tahun 1920-1922 yang menceritakan kehidupan Sang Pemudi dari keluarga Pusaka.', 'Pramoedya Ananta Toer', 'Balai Pustaka', 1922, 3),
('Bumi Manusia', 'Novel karya Pramoedya Ananta Toer yang diterbitkan pada tahun 1963.', 'Pramoedya Ananta Toer', 'Djambatan', 1963, 10),
('Rumah Kaca', 'Novel karya Pramoedya Ananta Toer yang diterbitkan pada tahun 1928.', 'Pramoedya Ananta Toer', 'Djambatan', 1928, 7),
('Tenggelam', 'Novel karya Pramoedya Ananta Toer yang diterbitkan pada tahun 1925.', 'Pramoedya Ananta Toer', 'Djambatan', 1925, 8),
('Sutan Takdir', 'Novel karya Pramoedya Ananta Toer yang diterbitkan pada tahun 1933.', 'Pramoedya Ananta Toer', 'Djambatan', 1933, 6),
('Layar Terkembang', 'Novel karya Pramoedya Ananta Toer yang diterbitkan pada tahun 1935.', 'Pramoedya Ananta Toer', 'Djambatan', 1935, 4);

-- Insert sample metadata for some books
INSERT INTO `buku_meta` (`id_buku`, `segera_hadir`) VALUES 
(1, 0), (2, 0), (3, 0), (4, 0), (5, 0);

COMMIT;
