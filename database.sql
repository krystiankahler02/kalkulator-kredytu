-- Dziennik ucznia - baza danych dla XAMPP (MariaDB/MySQL)

CREATE DATABASE IF NOT EXISTS dziennik_ucznia CHARACTER SET utf8mb4 COLLATE utf8mb4_polish_ci;
USE dziennik_ucznia;

DROP TABLE IF EXISTS oceny;
DROP TABLE IF EXISTS uzytkownicy;
DROP TABLE IF EXISTS uczniowie;
DROP TABLE IF EXISTS przedmioty;
DROP TABLE IF EXISTS klasy;

CREATE TABLE klasy (
    id_klasy INT NOT NULL AUTO_INCREMENT,
    nazwa VARCHAR(10) NOT NULL,
    rok_szkolny VARCHAR(9) NOT NULL,
    PRIMARY KEY (id_klasy),
    UNIQUE KEY uq_klasy_nazwa_rok (nazwa, rok_szkolny)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_polish_ci;

CREATE TABLE przedmioty (
    id_przedmiotu INT NOT NULL AUTO_INCREMENT,
    nazwa VARCHAR(60) NOT NULL,
    PRIMARY KEY (id_przedmiotu),
    UNIQUE KEY uq_przedmioty_nazwa (nazwa)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_polish_ci;

CREATE TABLE uczniowie (
    id_ucznia INT NOT NULL AUTO_INCREMENT,
    imie VARCHAR(50) NOT NULL,
    nazwisko VARCHAR(50) NOT NULL,
    id_klasy INT NOT NULL,
    PRIMARY KEY (id_ucznia),
    KEY idx_uczniowie_klasa (id_klasy),
    KEY idx_uczniowie_nazwisko_imie (nazwisko, imie),
    CONSTRAINT fk_uczniowie_klasy FOREIGN KEY (id_klasy)
        REFERENCES klasy (id_klasy) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_polish_ci;

-- id_ucznia jest ustawione tylko dla kont z rolą uczen
CREATE TABLE uzytkownicy (
    id_uzytkownika INT NOT NULL AUTO_INCREMENT,
    login VARCHAR(30) NOT NULL,
    haslo_hash VARCHAR(255) NOT NULL,
    rola VARCHAR(20) NOT NULL,
    id_ucznia INT NULL,
    PRIMARY KEY (id_uzytkownika),
    UNIQUE KEY uq_uzytkownicy_login (login),
    UNIQUE KEY uq_uzytkownicy_uczen (id_ucznia),
    CONSTRAINT fk_uzytkownicy_uczniowie FOREIGN KEY (id_ucznia)
        REFERENCES uczniowie (id_ucznia) ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT chk_uzytkownicy_rola CHECK (rola IN ('admin', 'nauczyciel', 'uczen')),
    CONSTRAINT chk_uzytkownicy_uczen CHECK (
        (rola = 'uczen' AND id_ucznia IS NOT NULL) OR (rola <> 'uczen' AND id_ucznia IS NULL)
    )
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_polish_ci;

CREATE TABLE oceny (
    id_oceny INT NOT NULL AUTO_INCREMENT,
    wartosc DECIMAL(2,1) NOT NULL,
    data_wystawienia DATE NOT NULL,
    id_ucznia INT NOT NULL,
    id_przedmiotu INT NOT NULL,
    PRIMARY KEY (id_oceny),
    KEY idx_oceny_uczen (id_ucznia),
    KEY idx_oceny_przedmiot (id_przedmiotu),
    KEY idx_oceny_data (data_wystawienia),
    CONSTRAINT fk_oceny_uczniowie FOREIGN KEY (id_ucznia)
        REFERENCES uczniowie (id_ucznia) ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_oceny_przedmioty FOREIGN KEY (id_przedmiotu)
        REFERENCES przedmioty (id_przedmiotu) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT chk_oceny_wartosc CHECK (wartosc BETWEEN 1 AND 6)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_polish_ci;

-- Dane testowe

INSERT INTO klasy (id_klasy, nazwa, rok_szkolny) VALUES
(1, '1A', '2026/2027'),
(2, '2B', '2026/2027'),
(3, '3C', '2026/2027');

INSERT INTO przedmioty (id_przedmiotu, nazwa) VALUES
(1, 'Matematyka'),
(2, 'Język polski'),
(3, 'Język angielski'),
(4, 'Historia'),
(5, 'Biologia'),
(6, 'Fizyka');

INSERT INTO uczniowie (id_ucznia, imie, nazwisko, id_klasy) VALUES
(1, 'Anna', 'Nowak', 1),
(2, 'Piotr', 'Wiśniewski', 1),
(3, 'Katarzyna', 'Wójcik', 1),
(4, 'Michał', 'Kowalczyk', 2),
(5, 'Zuzanna', 'Kamińska', 2),
(6, 'Jakub', 'Lewandowski', 2),
(7, 'Julia', 'Zielińska', 3),
(8, 'Tomasz', 'Szymański', 3);

-- Dodatkowi uczniowie do sprawdzenia stronicowania listy
INSERT INTO uczniowie (id_ucznia, imie, nazwisko, id_klasy) VALUES
(9, 'Oliwia', 'Malinowska', 1),
(10, 'Aleksander', 'Ostrowski', 2),
(11, 'Karolina', 'Zielińska', 3),
(12, 'Stanisław', 'Kamiński', 1),
(13, 'Gabriela', 'Woźniak', 2),
(14, 'Klara', 'Witkowska', 3),
(15, 'Karolina', 'Jankowska', 1),
(16, 'Hubert', 'Zieliński', 2),
(17, 'Bartosz', 'Zieliński', 3),
(18, 'Jan', 'Baran', 1),
(19, 'Mikołaj', 'Pawlak', 2),
(20, 'Alicja', 'Duda', 3),
(21, 'Natalia', 'Kozłowska', 1),
(22, 'Stanisław', 'Olszewski', 2),
(23, 'Lena', 'Duda', 3),
(24, 'Wiktoria', 'Rutkowska', 1),
(25, 'Mateusz', 'Jabłoński', 2),
(26, 'Martyna', 'Olszewska', 3),
(27, 'Natalia', 'Michalska', 1),
(28, 'Zofia', 'Sikora', 2),
(29, 'Amelia', 'Walczak', 3),
(30, 'Lena', 'Jankowska', 1),
(31, 'Filip', 'Król', 2),
(32, 'Weronika', 'Pawlak', 3),
(33, 'Lena', 'Baran', 1),
(34, 'Adam', 'Król', 2),
(35, 'Krzysztof', 'Rutkowski', 3),
(36, 'Kamil', 'Woźniak', 1),
(37, 'Kacper', 'Górski', 2),
(38, 'Aleksander', 'Zieliński', 3),
(39, 'Mikołaj', 'Duda', 1),
(40, 'Kamil', 'Zając', 2),
(41, 'Igor', 'Wójcik', 3),
(42, 'Igor', 'Krawczyk', 1),
(43, 'Dawid', 'Zieliński', 2),
(44, 'Zofia', 'Mazur', 3),
(45, 'Bartosz', 'Malinowski', 1),
(46, 'Dawid', 'Dąbrowski', 2),
(47, 'Laura', 'Baran', 3),
(48, 'Oliwia', 'Witkowska', 1),
(49, 'Kacper', 'Pawlak', 2),
(50, 'Bartosz', 'Pawłowski', 3),
(51, 'Natalia', 'Kwiatkowska', 1),
(52, 'Emilia', 'Kowalska', 2),
(53, 'Karolina', 'Piotrowska', 3),
(54, 'Maja', 'Kwiatkowska', 1),
(55, 'Pola', 'Pietrzak', 2),
(56, 'Szymon', 'Michalak', 3),
(57, 'Jan', 'Stępień', 1),
(58, 'Wiktor', 'Malinowski', 2),
(59, 'Laura', 'Kozłowska', 3),
(60, 'Laura', 'Zielińska', 1),
(61, 'Wiktoria', 'Walczak', 2),
(62, 'Amelia', 'Tomaszewska', 3),
(63, 'Maja', 'Duda', 1),
(64, 'Alicja', 'Olszewska', 2),
(65, 'Aleksander', 'Nowakowski', 3),
(66, 'Szymon', 'Adamczyk', 1),
(67, 'Krzysztof', 'Olszewski', 2),
(68, 'Alicja', 'Rutkowska', 3),
(69, 'Kamil', 'Górski', 1),
(70, 'Lena', 'Kwiatkowska', 2),
(71, 'Amelia', 'Adamczyk', 3),
(72, 'Natalia', 'Sikora', 1),
(73, 'Nikola', 'Olszewska', 2),
(74, 'Klara', 'Wójcik', 3),
(75, 'Mikołaj', 'Dąbrowski', 1),
(76, 'Kacper', 'Sikora', 2),
(77, 'Natalia', 'Majewska', 3),
(78, 'Wiktor', 'Ostrowski', 1);

-- Hasła: admin123, nauczyciel123, uczen123 (hash z password_hash)
INSERT INTO uzytkownicy (id_uzytkownika, login, haslo_hash, rola, id_ucznia) VALUES
(1, 'admin', '$2y$10$ME/939BEEzfLmziojWZpT.oV4p0dpelqNpcbBUBtzQW6ilLaw2npG', 'admin', NULL),
(2, 'nauczyciel', '$2y$10$4nTjtZmwHc8xzevH1SrEp.yANc6MQzFnw6bwPs3IeN2TJ1QqttRpi', 'nauczyciel', NULL),
(3, 'anowak', '$2y$10$Et6p9kQynw2YCozynBpTSeOwmoou8FidtksX6lTCb1gNX0t60Aiky', 'uczen', 1),
(4, 'pwisniewski', '$2y$10$Hvc8hvMtJBdtgoH8s3JkheEPbOuuiYBFGnPEbM3l8ibsrJSceonZC', 'uczen', 2);

INSERT INTO oceny (id_oceny, wartosc, data_wystawienia, id_ucznia, id_przedmiotu) VALUES
(1, 5.0, '2026-09-18', 1, 1),
(2, 4.5, '2026-10-07', 1, 2),
(3, 3.0, '2026-10-21', 1, 4),
(4, 6.0, '2026-11-12', 1, 3),
(5, 4.0, '2026-09-25', 2, 1),
(6, 2.5, '2026-10-14', 2, 6),
(7, 3.5, '2026-11-05', 2, 2),
(8, 5.0, '2026-10-02', 3, 5),
(9, 4.0, '2026-11-20', 3, 1),
(10, 3.0, '2026-09-30', 4, 1),
(11, 5.0, '2026-10-16', 4, 3),
(12, 4.5, '2026-11-09', 5, 4),
(13, 2.0, '2026-11-26', 6, 6),
(14, 5.5, '2026-10-28', 7, 2),
(15, 4.0, '2026-12-03', 8, 5);
