CREATE DATABASE crud_mahasiswa;
USE crud_mahasiswa;

CREATE TABLE mahasiswa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nim VARCHAR(20),
    nama_lengkap VARCHAR(100),
    jurusan VARCHAR(100),
    foto VARCHAR(255)
);