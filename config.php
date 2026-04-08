<?php

$host = 'localhost';
$user = 'root';
$password = '';
$database = 'users_db';

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

// Auto-create tables if they don't exist
$conn->query("CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

$conn->query("CREATE TABLE IF NOT EXISTS applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    fullname VARCHAR(150),
    ic_number VARCHAR(20),
    agama VARCHAR(50),
    jantina VARCHAR(10),
    bangsa VARCHAR(50),
    daerah VARCHAR(100),
    alamat TEXT,
    no_tel VARCHAR(20),
    no_bank VARCHAR(50),
    jenis_bank VARCHAR(50),
    pekerjaan_ibu VARCHAR(100),
    pekerjaan_bapa VARCHAR(100),
    penjaga VARCHAR(50),
    tanggungan INT,
    pendapatan DECIMAL(10,2),
    catatan TEXT,
    program VARCHAR(50),
    kursus VARCHAR(150),
    universiti VARCHAR(100),
    yuran DECIMAL(10,2),
    tempoh_pengajian VARCHAR(100),
    reasons TEXT,
    status VARCHAR(50) DEFAULT 'Pending Documents',
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
)");

$conn->query("CREATE TABLE IF NOT EXISTS documents (
    id INT AUTO_INCREMENT PRIMARY KEY,
    application_id INT NOT NULL,
    doc_name VARCHAR(100),
    original_name VARCHAR(255),
    file_path VARCHAR(500),
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (application_id) REFERENCES applications(id)
)");

?>
