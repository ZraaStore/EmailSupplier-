CREATE DATABASE stokakun;
USE stokakun;

CREATE TABLE akun (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100),
    password VARCHAR(100)
);
