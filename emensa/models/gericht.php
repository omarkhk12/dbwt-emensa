<?php
/**
 * Diese Datei enthält alle SQL Statements für die Tabelle "gerichte"
 */
function db_gericht_select_all() {
    try {
        $link = connectdb();

        $sql = 'SELECT id, name, beschreibung FROM gericht ORDER BY name';
        $result = mysqli_query($link, $sql);

        $data = mysqli_fetch_all($result, MYSQLI_BOTH);

        mysqli_close($link);
    }
    catch (\Throwable $ex) {
        $data = array(
            'error' => true,
            'error_code' => $ex->getCode(),
            'error_message' => $ex->getMessage()
        );
    }
    finally {
        return $data;
    }

}

/**
 * M4 Aufgabe 7c: Gerichte, die intern mehr als 2 € kosten, nach Name absteigend
 */
function db_gericht_intern_ueber_2_euro() {
    $link = connectdb();

    $sql = "SELECT name, preis_intern FROM gericht
            WHERE preis_intern > 2
            ORDER BY name DESC";
    $result = mysqli_query($link, $sql);

    $data = mysqli_fetch_all($result, MYSQLI_ASSOC);

    mysqli_close($link);
    return $data;
}

/**
 * M4 Aufgabe 8: Gerichte für die Hauptseite mit den Codes ihrer Allergene
 * $sortierung ist schon geprüft: nur 'ASC' oder 'DESC'
 */
function db_gericht_mit_allergenen(string $sortierung) {
    $link = connectdb();

    $sql = "SELECT g.id, g.name, g.preis_intern, g.preis_extern,
                   GROUP_CONCAT(gha.code ORDER BY gha.code SEPARATOR ', ') AS allergene
            FROM gericht g
            LEFT JOIN gericht_hat_allergen gha ON gha.gericht_id = g.id
            GROUP BY g.id, g.name, g.preis_intern, g.preis_extern
            ORDER BY g.name $sortierung
            LIMIT 10";
    $result = mysqli_query($link, $sql);

    $data = mysqli_fetch_all($result, MYSQLI_ASSOC);

    mysqli_close($link);
    return $data;
}

/**
 * M4 Aufgabe 8: Allergene, die in den übergebenen Gerichten vorkommen
 */
function db_allergene_von_gerichten(array $ids) {
    $ids = array_map('intval', $ids);      // nur Zahlen ins SQL
    if (count($ids) === 0) {
        return [];
    }

    $link = connectdb();

    $sql = "SELECT DISTINCT a.code, a.name
            FROM allergen a
            JOIN gericht_hat_allergen gha ON gha.code = a.code
            WHERE gha.gericht_id IN (" . implode(',', $ids) . ")
            ORDER BY a.code";
    $result = mysqli_query($link, $sql);

    $data = mysqli_fetch_all($result, MYSQLI_ASSOC);

    mysqli_close($link);
    return $data;
}

/**
 * M4 Aufgabe 8: Anzahl der Gerichte
 */
function db_gericht_anzahl() {
    $link = connectdb();

    $result = mysqli_query($link, "SELECT COUNT(*) AS anzahl FROM gericht");
    $anzahl = (int)mysqli_fetch_assoc($result)['anzahl'];

    mysqli_close($link);
    return $anzahl;
}
