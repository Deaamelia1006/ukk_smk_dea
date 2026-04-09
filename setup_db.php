<?php
$servername = "localhost";
$username = "root";
$password = "";

// Disable error reporting for cleaner output during connection check
error_reporting(E_ALL);
mysqli_report(MYSQLI_REPORT_STRICT | MYSQLI_REPORT_ERROR);

try {
    // Create connection
    $conn = new mysqli($servername, $username, $password);
    echo "Connected successfully to MySQL server.\n";

    // Create database
    $sql = "CREATE DATABASE IF NOT EXISTS perpustakaan";
    $conn->query($sql);
    echo "Database 'perpustakaan' created or exists.\n";

    $conn->select_db("perpustakaan");

    // Tables
    $tables = [
        "users" => "CREATE TABLE IF NOT EXISTS users (
            id_user INT AUTO_INCREMENT PRIMARY KEY,
            nama VARCHAR(255) NOT NULL,
            username VARCHAR(50) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            role ENUM('admin', 'user') NOT NULL
        )",
        "buku" => "CREATE TABLE IF NOT EXISTS buku (
            id_buku INT AUTO_INCREMENT PRIMARY KEY,
            judul VARCHAR(255) NOT NULL,
            pengarang VARCHAR(255) NOT NULL,
            penerbit VARCHAR(255) NOT NULL,
            tahun_terbit YEAR NOT NULL,
            stok INT NOT NULL,
            gambar VARCHAR(255) DEFAULT 'default.jpg'
        )",
        "peminjaman" => "CREATE TABLE IF NOT EXISTS peminjaman (
            id_pinjam INT AUTO_INCREMENT PRIMARY KEY,
            id_user INT NOT NULL,
            id_buku INT NOT NULL,
            tgl_pinjam DATE NOT NULL,
            tgl_kembali DATE,
            status ENUM('diajukan', 'dipinjam', 'dikembalikan') DEFAULT 'diajukan',
            FOREIGN KEY (id_user) REFERENCES users(id_user),
            FOREIGN KEY (id_buku) REFERENCES buku(id_buku)
        )"
    ];

    foreach ($tables as $name => $sql) {
        $conn->query($sql);
        echo "Table '$name' checked/created.\n";
    }

    // Default Users
    // Admin password: admin
    // User password: user
    $sql_users = "INSERT IGNORE INTO users (id_user, nama, username, password, role) VALUES 
    (1, 'Administrator', 'admin', MD5('admin'), 'admin'), 
    (2, 'User Satu', 'user', MD5('user'), 'user')";
    
    $conn->query($sql_users);
    echo "Default users inserted.\n";

    $conn->close();

} catch (mysqli_sql_exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    exit(1);
} catch (Exception $e) {
    echo "General Error: " . $e->getMessage() . "\n";
    exit(1);
}
?>
