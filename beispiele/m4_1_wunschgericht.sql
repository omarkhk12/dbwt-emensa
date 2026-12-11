-- Praktikum DBWT. Autor: Khashman Alturki, Team: 605
-- Meilenstein 4, Aufgabe 1

USE emensawerbeseite;

-- 1.2) Struktur anlegen
-- Relationen:
--   ersteller(email, name)
--   wunschgericht(nummer, name, beschreibung, erstellt_am, ersteller_email -> ersteller.email)

CREATE TABLE ersteller (
    email VARCHAR(200) NOT NULL,
    name  VARCHAR(100) NOT NULL DEFAULT 'anonym',
    PRIMARY KEY (email)
);

CREATE TABLE wunschgericht (
    nummer          INT8          NOT NULL AUTO_INCREMENT,
    name            VARCHAR(80)   NOT NULL,
    beschreibung    VARCHAR(800)  NOT NULL,
    erstellt_am     DATE          NOT NULL,
    ersteller_email VARCHAR(200)  NOT NULL,
    PRIMARY KEY (nummer),
    CONSTRAINT fk_wunschgericht_ersteller
        FOREIGN KEY (ersteller_email) REFERENCES ersteller (email)
);


-- 1.6 a) Die neuesten 5 Wunschgerichte vollständig
SELECT w.nummer, w.name, w.beschreibung, w.erstellt_am,
       e.name AS ersteller_name, e.email AS ersteller_email
FROM wunschgericht w
JOIN ersteller e ON e.email = w.ersteller_email
ORDER BY w.erstellt_am DESC, w.nummer DESC
LIMIT 5;

-- 1.6 b) Anzahl der Wünsche pro Ersteller:in
SELECT e.name, e.email, COUNT(w.nummer) AS anzahl_wuensche
FROM ersteller e
LEFT JOIN wunschgericht w ON w.ersteller_email = e.email
GROUP BY e.email, e.name
ORDER BY anzahl_wuensche DESC, e.name;
