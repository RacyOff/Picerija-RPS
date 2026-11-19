
CREATE DATABASE IF NOT EXISTS picerija_deset_zvezd
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE picerija_deset_zvezd;

CREATE TABLE jedi (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    naziv VARCHAR(100) NOT NULL,
    opis TEXT,
    cena DECIMAL(6, 2) DEFAULT NULL,
    CHECK (cena IS NULL OR cena >= 0)
);

CREATE TABLE rezervacije (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    ime_priimek VARCHAR(100) NOT NULL,
    email VARCHAR(254) NOT NULL,
    datum DATE NOT NULL,
    ura TIME NOT NULL,
    stevilo_oseb TINYINT UNSIGNED NOT NULL,
    ustvarjeno TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CHECK (stevilo_oseb BETWEEN 1 AND 30)
);

CREATE TABLE sporocila (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    ime VARCHAR(50) NOT NULL,
    priimek VARCHAR(50) NOT NULL,
    email VARCHAR(254) NOT NULL,
    sporocilo TEXT NOT NULL,
    ustvarjeno TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- Cene niso navedene na spletni strani, zato jih dopolni pozneje.
INSERT INTO jedi (naziv, opis, cena) VALUES
('Pizza Napolitana z dodatkom', 'Pizza Napolitana z dodatkom (pomfri ali pražen krompir)', NULL),
('Pizza de NewYork z dodatkom', 'Pizza de NewYork z dodatkom (pomfri ali pražen krompir)', NULL),
('Burger z dodatkom', NULL, NULL),
('Burger', NULL, NULL),
('Pizza', NULL, NULL);
