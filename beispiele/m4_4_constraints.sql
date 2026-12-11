-- Praktikum DBWT. Autor: Khashman Alturki, Team: 605
-- Meilenstein 4, Aufgabe 4
-- Ausgangslage: Fremdschlüssel aus M3 Aufgabe 7 (fk_gha_allergen, fk_gha_gericht,
-- fk_ghk_gericht, fk_ghk_kategorie, fk_kategorie_eltern) ohne ON DELETE/ON UPDATE.

USE emensawerbeseite;

-- 4.1) Kombination aus Gericht und Kategorie ist einzigartig
--      In gericht_hat_kategorie stand (1, 3) doppelt (Testeintrag aus M3).
--      ALTER IGNORE (MariaDB) legt UNIQUE trotzdem an und entfernt dabei die Duplikate.
ALTER IGNORE TABLE gericht_hat_kategorie
    ADD CONSTRAINT uq_ghk_gericht_kategorie UNIQUE (gericht_id, kategorie_id);

-- 4.2) Suche nach Namen in gericht beschleunigen (Index)
ALTER TABLE gericht
    ADD INDEX idx_gericht_name (name);

-- 4.3) Gericht löschen -> Zuordnungen zu Kategorien und Allergenen mitlöschen
--      Ein Fremdschlüssel lässt sich nicht ändern, nur löschen und neu anlegen.
ALTER TABLE gericht_hat_kategorie DROP FOREIGN KEY fk_ghk_gericht;
ALTER TABLE gericht_hat_kategorie
    ADD CONSTRAINT fk_ghk_gericht
        FOREIGN KEY (gericht_id) REFERENCES gericht (id)
        ON DELETE CASCADE;

ALTER TABLE gericht_hat_allergen DROP FOREIGN KEY fk_gha_gericht;
ALTER TABLE gericht_hat_allergen
    ADD CONSTRAINT fk_gha_gericht
        FOREIGN KEY (gericht_id) REFERENCES gericht (id)
        ON DELETE CASCADE;

-- 4.4) Kategorie nur löschbar ohne zugeordnete Gerichte und ohne Kindkategorien
ALTER TABLE gericht_hat_kategorie DROP FOREIGN KEY fk_ghk_kategorie;
ALTER TABLE gericht_hat_kategorie
    ADD CONSTRAINT fk_ghk_kategorie
        FOREIGN KEY (kategorie_id) REFERENCES kategorie (id)
        ON DELETE RESTRICT;

ALTER TABLE kategorie DROP FOREIGN KEY fk_kategorie_eltern;
ALTER TABLE kategorie
    ADD CONSTRAINT fk_kategorie_eltern
        FOREIGN KEY (eltern_id) REFERENCES kategorie (id)
        ON DELETE RESTRICT;

-- 4.5) Allergen-Code ändern -> Code in gericht_hat_allergen automatisch mitändern
ALTER TABLE gericht_hat_allergen DROP FOREIGN KEY fk_gha_allergen;
ALTER TABLE gericht_hat_allergen
    ADD CONSTRAINT fk_gha_allergen
        FOREIGN KEY (code) REFERENCES allergen (code)
        ON UPDATE CASCADE;

-- 4.6) gericht_id + kategorie_id als Primärschlüssel
ALTER TABLE gericht_hat_kategorie
    ADD PRIMARY KEY (gericht_id, kategorie_id);


-- ---------- Tests (einzeln mit Strg+Enter ausführen) ----------
-- 4.1 / 4.6: doppelte Zuordnung -> Fehler 1062 Duplicate entry
-- INSERT INTO gericht_hat_kategorie (gericht_id, kategorie_id) VALUES (1, 3);

-- 4.2: Index wird benutzt (Spalte key zeigt den Index)
-- EXPLAIN SELECT * FROM gericht WHERE name = 'Lasagne';

-- 4.4: Kategorie 3 hat Gerichte, Kategorie 2 hat Kinder -> Fehler 1451
-- DELETE FROM kategorie WHERE id = 3;
-- DELETE FROM kategorie WHERE id = 2;

-- 4.5: Code ändern, danach steht 'h9' auch in gericht_hat_allergen
-- UPDATE allergen SET code = 'h9' WHERE code = 'h3';
-- SELECT * FROM gericht_hat_allergen WHERE code = 'h9';
-- UPDATE allergen SET code = 'h3' WHERE code = 'h9';   -- zurücksetzen

-- 4.3: Gericht 1 löschen -> Zuordnungen verschwinden mit
-- (nur in einer Transaktion testen, damit die Daten erhalten bleiben)
-- START TRANSACTION;
-- DELETE FROM gericht WHERE id = 1;
-- SELECT * FROM gericht_hat_allergen  WHERE gericht_id = 1;   -- leer
-- SELECT * FROM gericht_hat_kategorie WHERE gericht_id = 1;   -- leer
-- ROLLBACK;
