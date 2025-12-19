CREATE DATABASE presensi_db;
USE presensi_db;

-- TABEL ADMIN
CREATE TABLE admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50),
    password VARCHAR(255)
);

-- TABEL MAHASISWA
CREATE TABLE mahasiswa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nim VARCHAR(20) UNIQUE,
    nama VARCHAR(100)
);

-- ADMIN DEFAULT
INSERT INTO admin (username, password)
VALUES ('admin', '$2y$10$a9dO1eDyeY9x/3ik7UTPu.w6.s5OrizdCI0duHJnLtnBgbk7YB6aK');
