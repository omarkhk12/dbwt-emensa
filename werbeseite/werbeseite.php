<?php
/**
 * Praktikum DBWT. Autoren:
 * Khashman Alturki
 * Team: 605
 */
date_default_timezone_set('Europe/Berlin');
session_start();

function preis(float $preis): string
{
    return number_format($preis, 2, ',', '.');
}

// M4 Aufgabe 2: jede Ausgabe von Daten wird HTML-maskiert (Schutz vor XSS)
function e($text): string
{
    return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8');
}

// M4 Aufgabe 2.2: CSRF-Token einmal pro Sitzung erzeugen
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Verbindung zur Datenbank
mysqli_report(MYSQLI_REPORT_OFF);
$link = mysqli_connect("localhost", "root", "0000", "emensawerbeseite");
if (!$link) {
    error_log("DB-Verbindung fehlgeschlagen: " . mysqli_connect_error());
    exit("Die Seite ist gerade nicht erreichbar. Bitte versuchen Sie es später erneut.");
}
mysqli_set_charset($link, 'utf8mb4');

// Sortierung kommt per URL: werbeseite.php?sort=asc oder ?sort=desc
// Whitelist: nur 'ASC' oder 'DESC' landet im SQL, nie die Eingabe selbst
$sortierung = (($_GET['sort'] ?? 'asc') === 'desc') ? 'DESC' : 'ASC';
$naechsteSortierung = ($sortierung === 'ASC') ? 'desc' : 'asc';

// Gerichte mit Name, Preisen und den Codes ihrer Allergene
$sql = "SELECT g.id, g.name, g.preis_intern, g.preis_extern,
               GROUP_CONCAT(gha.code ORDER BY gha.code SEPARATOR ', ') AS allergene
        FROM gericht g
        LEFT JOIN gericht_hat_allergen gha ON gha.gericht_id = g.id
        GROUP BY g.id, g.name, g.preis_intern, g.preis_extern
        ORDER BY g.name $sortierung
        LIMIT 10";

$result = mysqli_query($link, $sql);
if (!$result) {
    error_log("Fehler bei der Abfrage: " . mysqli_error($link));
    exit("Die Gerichte konnten nicht geladen werden.");
}

$gerichteAusDb = [];
while ($row = mysqli_fetch_assoc($result)) {
    $gerichteAusDb[] = $row;
}
mysqli_free_result($result);

// Liste der Allergene, die in den angezeigten Gerichten vorkommen
$verwendeteAllergene = [];
$ids = array_map('intval', array_column($gerichteAusDb, 'id'));   // nur Zahlen ins SQL
if (count($ids) > 0) {
    $sql = "SELECT DISTINCT a.code, a.name
            FROM allergen a
            JOIN gericht_hat_allergen gha ON gha.code = a.code
            WHERE gha.gericht_id IN (" . implode(',', $ids) . ")
            ORDER BY a.code";

    $result = mysqli_query($link, $sql);
    if (!$result) {
        error_log("Fehler bei der Abfrage: " . mysqli_error($link));
        exit("Die Allergene konnten nicht geladen werden.");
    }
    while ($row = mysqli_fetch_assoc($result)) {
        $verwendeteAllergene[] = $row;
    }
    mysqli_free_result($result);
}

// ---------- Newsletter-Anmeldung ----------
$name = '';
$email = '';
$sprache = 'de';
$fehler = [];
$erfolg = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['vorname'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $sprache = ($_POST['sprache'] ?? 'de') === 'en' ? 'en' : 'de';

    // 0. CSRF: Formular muss von unserer Seite kommen
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
        $fehler[] = 'Ungültige Anfrage. Bitte laden Sie die Seite neu.';
    }

    // 1. Name: nicht leer, auch nicht nur Leerzeichen oder unsichtbare Zeichen
    $nameOhneLeerzeichen = preg_replace('/[\s\p{Z}\p{C}]/u', '', $name);
    if ($nameOhneLeerzeichen === '') {
        $fehler[] = 'Bitte geben Sie Ihren Namen ein.';
    }

    // 2. Datenschutz muss angehakt sein
    if (!isset($_POST['datenschutz'])) {
        $fehler[] = 'Bitte stimmen Sie den Datenschutzbestimmungen zu.';
    }

    // 3. E-Mail: gültiges Format, keine Wegwerf-Adressen
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $fehler[] = 'Ihre E-Mail entspricht nicht den Vorgaben.';
    } else {
        $domain = strtolower(substr($email, strpos($email, '@') + 1));
        if ($domain === 'wegwerfmail.de' || str_starts_with($domain, 'trashmail.')) {
            $fehler[] = 'Wegwerf-E-Mail-Adressen sind nicht erlaubt.';
        }
    }

    // 4. Alles gültig: mit Prepared Statement speichern (M4 Aufgabe 2: SQL-Injection)
    if (count($fehler) === 0) {
        $stmt = mysqli_prepare($link,
            "INSERT INTO newsletter_anmeldung (name, email, sprache, anmeldedatum)
             VALUES (?, ?, ?, NOW())");
        mysqli_stmt_bind_param($stmt, 'sss', $name, $email, $sprache);

        if (!mysqli_stmt_execute($stmt)) {
            error_log("Fehler beim Speichern: " . mysqli_stmt_error($stmt));
            exit("Ihre Anmeldung konnte nicht gespeichert werden.");
        }
        mysqli_stmt_close($stmt);

        $erfolg = true;
        $name = $email = '';   // Formular nach Erfolg leeren
        $sprache = 'de';
    }
}

// Statistiken
// 1. Besuche: Zähler aus Datei lesen, um 1 erhöhen, zurückschreiben
$zaehlerDatei = 'besuche.txt';
$besuche = 0;
if (file_exists($zaehlerDatei)) {
    $besuche = (int)file_get_contents($zaehlerDatei);
}
$besuche++;
file_put_contents($zaehlerDatei, $besuche);

// 2. Anzahl Anmeldungen zum Newsletter aus der Datenbank
$result = mysqli_query($link, "SELECT COUNT(*) AS anzahl FROM newsletter_anmeldung");
$anzahlAnmeldungen = $result ? mysqli_fetch_assoc($result)['anzahl'] : 0;

// 3. Anzahl Speisen aus der Datenbank
$result = mysqli_query($link, "SELECT COUNT(*) AS anzahl FROM gericht");
$anzahlSpeisen = $result ? mysqli_fetch_assoc($result)['anzahl'] : 0;

mysqli_close($link);
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Ihre E-Mensa</title>

    <style>
        /* Allgemeine Seiteneinstellungen */
        body {
            font-family: sans-serif;
            margin: 20px 40px;
            color: #333;
        }

        /* Navigation oben */
        nav {
            display: flex;
            gap: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid #0c0c0c;
            margin-bottom: 30px;
        }

        nav a {
            text-decoration: none;
            color: #131313;
            font-weight: bold;
        }

        nav a:hover {
            color: #cdd1ac;
        }

        /* Überschriften */
        h1::first-letter, h2::first-letter {
            font-size: 130%;
            color: #10100f;
        }

        /* Tabellen-Styling */
        table {
            border-collapse: separate;
            border-spacing: 2px;
            width: auto;
            border: 1px solid #100f0f;
            padding: 2px;
            margin-bottom: 30px;
        }

        th {
            font-weight: bold;
            background-color: white;
            padding: 8px;
            text-align: left;
        }

        td {
            padding: 8px;
            line-height: 1.5;
            vertical-align: middle;
        }

        /* E-Mensa in Zahlen */
        .zahlen-container {
            display: flex;
            justify-content: space-around;
            margin: 25px 0 40px 0;
            text-align: center;
        }

        .zahl {
            font-weight: bold;
            font-size: 22px;
        }

        /* Formular-Styling */
        .newsletter-form {
            margin: 20px 0 40px 0;
        }

        .form-zeile {
            display: flex;
            gap: 25px;
            margin-bottom: 15px;
        }

        .input-box {
            display: flex;
            flex-direction: column;
        }

        .input-box label {
            font-size: 14px;
            margin-bottom: 5px;
        }

        .input-box input, .input-box select {
            padding: 6px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        .form-zeile-unten {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 600px;
        }

        .btn-submit {
            padding: 6px 16px;
            border-radius: 12px;
            border: 1px solid #999;
            background-color: #e0e0e0;
            color: #333;
            cursor: pointer;
        }

        /* Rückmeldungen Newsletter (Aufgabe 9) */
        .meldung {
            padding: 10px 15px;
            border-radius: 6px;
            margin-bottom: 15px;
            max-width: 600px;
        }
        .meldung-erfolg {
            border: 1px solid #2e7d32;
            background-color: #e8f5e9;
        }
        .meldung-fehler {
            border: 1px solid #b00020;
            background-color: #fdecea;
        }

        /* Liste "Das ist uns wichtig" */
        #wichtig-fuer-uns ul {
            padding-left: 20px;
            line-height: 1.8;
        }

        /* Footer */
        footer {
            margin-top: 50px;
            padding-top: 15px;
            border-top: 1.5px solid #0c0b0b;
        }

        .footer-style {
            list-style: none;
            display: flex;
            justify-content: center;
            gap: 25px;
            padding: 0;
            margin: 0;
        }

        .footer-style a {
            text-decoration: none;
            color: #131313;
        }

        .footer-style a:hover {
            color: #0e0e0e;
        }
        /* Kasten um die Ankündigung */
        #ankuendigung {
            border: 1px solid #131312;
            padding: 15px 20px;
            border-radius: 6px;
            background-color: white;
            margin-bottom: 30px;
        }
        .gericht-bild {
            width: 120px;
            height: 80px;
            object-fit: cover;
            border-radius: 4px;
            display: block;
        }
    </style>
</head>

<body>
<nav>
    <a href="#ankuendigung">Ankündigung</a>
    <a href="#speisen">Speisen</a>
    <a href="#zahlen">Zahlen</a>
    <a href="#kontakt">Kontakt</a>
    <a href="#wichtig-fuer-uns">Wichtig für uns</a>
    <a href="wunschgericht.php">Wunschgericht melden</a>
</nav>
<h1>Bald gibt es Essen auch online ?</h1>
<div id="ankuendigung">

    <p>
        Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.
        Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.
    </p>
</div>


<div id="speisen">
    <h1>Köstlichkeiten, die Sie erwarten</h1>
    <p>
        Sortierung: <?php echo ($sortierung === 'ASC') ? 'aufsteigend' : 'absteigend'; ?>
        <a href="werbeseite.php?sort=<?php echo $naechsteSortierung; ?>#speisen">
            <?php echo ($naechsteSortierung === 'asc') ? 'aufsteigend sortieren' : 'absteigend sortieren'; ?>
        </a>
    </p>
    <table>
        <thead>
        <tr>
            <th>Gericht</th>
            <th>Preis intern</th>
            <th>Preis extern</th>
            <th>Allergene</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($gerichteAusDb as $gericht): ?>
            <tr>
                <td><?php echo e($gericht['name']); ?></td>
                <td><?php echo preis($gericht['preis_intern']); ?></td>
                <td><?php echo preis($gericht['preis_extern']); ?></td>
                <td><?php echo e($gericht['allergene'] ?? '-'); ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <h2>Verwendete Allergene</h2>
    <ul>
        <?php foreach ($verwendeteAllergene as $allergen): ?>
            <li><?php echo e($allergen['code']); ?>: <?php echo e($allergen['name']); ?></li>
        <?php endforeach; ?>
    </ul>
</div>


<section id="zahlen">
    <h2>E-Mensa in Zahlen</h2>

    <div class="zahlen-container">
        <div class="zahlen-item">
            <span class="zahl"><?php echo e($besuche); ?></span> Besuche
        </div>
        <div class="zahlen-item">
            <span class="zahl"><?php echo e($anzahlAnmeldungen); ?></span> Anmeldungen zum Newsletter
        </div>
        <div class="zahlen-item">
            <span class="zahl"><?php echo e($anzahlSpeisen); ?></span> Speisen
        </div>
    </div>
</section>

<section id="kontakt">
    <h2>Interesse geweckt? Wir informieren Sie!</h2>

    <?php if ($erfolg): ?>
        <div class="meldung meldung-erfolg">Vielen Dank! Ihre Anmeldung zum Newsletter wurde gespeichert.</div>
    <?php elseif (count($fehler) > 0): ?>
        <div class="meldung meldung-fehler">
            Ihre Anmeldung konnte nicht gespeichert werden:
            <ul>
                <?php foreach ($fehler as $f): ?>
                    <li><?php echo e($f); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="werbeseite.php#kontakt" method="post" class="newsletter-form">
        <input type="hidden" name="csrf_token" value="<?php echo e($_SESSION['csrf_token']); ?>">
        <div class="form-zeile">
            <div class="input-box">
                <label for="name">Ihr Name:</label>
                <input type="text" id="name" name="vorname" placeholder="Vorname"
                       value="<?php echo e($name); ?>" required>
            </div>

            <div class="input-box">
                <label for="email">Ihre E-Mail:</label>
                <input type="email" id="email" name="email" placeholder="Email"
                       value="<?php echo e($email); ?>" required>
            </div>

            <div class="input-box">
                <label for="sprache">Newsletter bitte in:</label>
                <select id="sprache" name="sprache">
                    <option value="de" <?php if ($sprache === 'de') echo 'selected'; ?>>Deutsch</option>
                    <option value="en" <?php if ($sprache === 'en') echo 'selected'; ?>>English</option>
                </select>
            </div>
        </div>

        <div class="form-zeile-unten">
            <div>
                <input type="checkbox" id="datenschutz" name="datenschutz" required>
                <label for="datenschutz">Den Datenschutzbestimmungen stimme ich zu</label>
            </div>

            <button type="submit" class="btn-submit">Zum Newsletter anmelden</button>
        </div>
    </form>
</section>
<section id="wichtig-fuer-uns">
    <h2>Das ist uns wichtig</h2>
    <div>
        <ul>
            <li>Beste frische saisonale Zutaten</li>
            <li>Ausgewagene abwecheslungsreiche Gerichte</li>
            <li>Sauberkeit</li>
        </ul>
    </div>
</section>


<footer>
    <ul class="footer-style">
        <li>(c) E-Mensa GmbH</li>
        <li>(c) Khashman Alturki</li>
        <li><a href="#">Impressum</a></li>
    </ul>
</footer>
</body>
</html>