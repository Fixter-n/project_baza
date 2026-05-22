CREATE DATABASE IF NOT EXISTS firma_szkoleniowa;
USE firma_szkoleniowa;
DROP TABLE IF EXISTS zapisy;
DROP TABLE IF EXISTS szkolenia;
DROP TABLE IF EXISTS trenerzy;
DROP TABLE IF EXISTS kursanci;
CREATE TABLE kursanci (
   id INT AUTO_INCREMENT PRIMARY KEY,
   imie VARCHAR(50),
   nazwisko VARCHAR(50),
   email VARCHAR(100)
);
CREATE TABLE trenerzy (
   id INT AUTO_INCREMENT PRIMARY KEY,
   imie VARCHAR(50),
   nazwisko VARCHAR(50)
);
CREATE TABLE szkolenia (
   id INT AUTO_INCREMENT PRIMARY KEY,
   nazwa VARCHAR(100),
   cena DECIMAL(10,2),
   trener_id INT,
   FOREIGN KEY (trener_id) REFERENCES trenerzy(id)
);
CREATE TABLE zapisy (
   id INT AUTO_INCREMENT PRIMARY KEY,
   kursant_id INT,
   szkolenie_id INT,
   FOREIGN KEY (kursant_id) REFERENCES kursanci(id),
   FOREIGN KEY (szkolenie_id) REFERENCES szkolenia(id)
);
INSERT INTO kursanci (imie, nazwisko, email) VALUES
('Jan','Kowalski','jan@gmail.com'),
('Anna','Nowak','anna@gmail.com'),
('Piotr','Wisniewski','piotr@gmail.com'),
('Ola','Mazur','ola@gmail.com');
INSERT INTO trenerzy (imie, nazwisko) VALUES
('Adam','Nowak'),
('Ewa','Kowalczyk');
INSERT INTO szkolenia (nazwa, cena, trener_id) VALUES
('Java podstawy',1000,1),
('SQL kurs',800,1),
('Excel zaawansowany',900,2);
INSERT INTO zapisy (kursant_id, szkolenie_id) VALUES
(1,1),
(2,2),
(3,3),
(1,2),
(4,1);