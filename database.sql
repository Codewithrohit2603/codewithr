CREATE DATABASE ghar_ki_rasoi;

USE ghar_ki_rasoi;

CREATE TABLE users(

id INT AUTO_INCREMENT PRIMARY KEY,
name VARCHAR(100),
email VARCHAR(100),
password VARCHAR(255)

);

CREATE TABLE orders(

id INT AUTO_INCREMENT PRIMARY KEY,
food VARCHAR(100),
address TEXT

);