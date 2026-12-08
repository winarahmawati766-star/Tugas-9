
CREATE DATABASE IF NOT EXISTS toko_baju;

USE toko_baju;

CREATE TABLE IF NOT EXISTS baju (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    ukuran VARCHAR(10) NOT NULL,
    harga INT NOT NULL,
    stok INT NOT NULL,
    deskripsi TEXT
);

INSERT INTO baju (nama, ukuran, harga, stok, deskripsi)
VALUES
('Kaos Polos', 'M', 75000, 10, 'Kaos polos nyaman dipakai'),
('Kemeja Wanita', 'L', 120000, 8, 'Kemeja wanita casual'),
('Hoodie', 'XL', 150000, 5, 'Hoodie hangat dan nyaman');