CREATE DATABASE wypozyczalnia;
USE wypozyczalnia;

CREATE TABLE samochody (
    id INT AUTO_INCREMENT PRIMARY KEY,
    marka VARCHAR(50),
    model VARCHAR(50),
    cena DECIMAL(8,2),
    zdjecie VARCHAR(100)
);

CREATE TABLE rezerwacje (
    id INT AUTO_INCREMENT PRIMARY KEY,
    samochod_id INT,
    imie_nazwisko VARCHAR(100),
    email VARCHAR(100),
    telefon VARCHAR(30),
    data_od DATE,
    data_do DATE,
    koszt DECIMAL(8,2),
    FOREIGN KEY (samochod_id) REFERENCES samochody(id)
);

INSERT INTO samochody (marka, model, cena, zdjecie) VALUES
('Toyota', 'Yaris Cross', 220, 'zdjecia/toyota.jpg'),
('Kia', 'Sportage', 280, 'zdjecia/kia.jpg'),
('Opel', 'Mokka', 200, 'zdjecia/opel.jpg'),
('Skoda', 'Kamiq Monte Carlo', 230, 'zdjecia/skoda.jpg'),
('Audi', 'S3', 350, 'zdjecia/audi.jpg'),
('BMW', 'Seria 1', 260, 'zdjecia/bmw.jpg'),
('Tesla', 'Model 3', 400, 'zdjecia/tesla.jpg'),
('Hyundai', 'IONIQ 9', 450, 'zdjecia/hyundai.jpg'),
('Honda', 'CR-V', 300, 'zdjecia/honda.jpg'),
('Lexus', 'RZ', 420, 'zdjecia/lexus.jpg');
