CREATE DATABASE IF NOT EXISTS rumah_makan;
USE rumah_makan;

CREATE TABLE IF NOT EXISTS menu (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_menu VARCHAR(255) NOT NULL,
    harga INT NOT NULL,
    deskripsi TEXT,
    gambar VARCHAR(255)
);

CREATE TABLE IF NOT EXISTS admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(255) NOT NULL,
    password VARCHAR(255) NOT NULL
);

-- Insert a default admin account (username: admin, password: password123)
-- MD5 is used here for simplicity in this basic app, though in real-world scenarios password_hash() should be used.
INSERT INTO admin (username, password) VALUES ('admin', MD5('password123'));

-- Insert some dummy menu data
INSERT INTO menu (nama_menu, harga, deskripsi, gambar) VALUES
('Nasi Goreng Spesial', 25000, 'Nasi goreng dengan telur, ayam, dan sayuran segar.', 'nasi_goreng.jpg'),
('Ayam Bakar Madu', 30000, 'Ayam bakar dengan bumbu madu pilihan.', 'ayam_bakar.jpg'),
('Es Teh Manis', 5000, 'Teh manis dingin menyegarkan.', 'es_teh.jpg');
