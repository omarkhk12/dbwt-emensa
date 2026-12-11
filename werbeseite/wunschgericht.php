<?php
/**
 * Praktikum DBWT. Autoren:
 * Khashman Alturki
 * Team: 605
 * Meilenstein 4, Aufgabe 1.3 (Formular) und Aufgabe 2 (Security)
 */
session_start();

function e($text): string
{
    return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8');
}

// CSRF-Token einmal pro Sitzung erzeugen
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$gerichtName  = '';
$beschreibung = '';
$erstellerName = '';
$email = '';
$fehler = [];
$erfolg = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $gerichtName   = trim($_POST['gericht_name'] ?? '');
    $beschreibung  = trim($_POST['beschreibung'] ?? '');
    $erstellerName = trim($_POST['ersteller_name'] ?? '');
    $email         = trim($_POST['email'] ?? '');

    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
        $fehler[] = 'Ungültige Anfrage. Bitte laden Sie die Seite neu.';
    }
    if ($gerichtName === '') {
        $fehler[] = 'Bitte geben Sie den Namen des Gerichts ein.';
    }
    if ($beschreibung === '') {
        $fehler[] = 'Bitte beschreiben Sie das Gericht.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $fehler[] = 'Bitte geben Sie eine gültige E-Mail-Adresse ein.';
    }

    if (count($fehler) === 0) {
        // Kein Name eingegeben -> "anonym" speichern
        $nameFuerDb = ($erstellerName === '') ? 'anonym' : $erstellerName;

        mysqli_report(MYSQLI_REPORT_OFF);
        $link = mysqli_connect("localhost", "root", "0000", "emensawerbeseite");
        if (!$link) {
            error_log("DB-Verbindung fehlgeschlagen: " . mysqli_connect_error());
            exit("Die Seite ist gerade nicht erreichbar. Bitte versuchen Sie es später erneut.");
        }
        mysqli_set_charset($link, 'utf8mb4');

        // 1. Ersteller:in speichern. Gibt es die E-Mail schon, nur den Namen aktualisieren.
        $stmt = mysqli_prepare($link,
            "INSERT INTO ersteller (email, name) VALUES (?, ?)
             ON DUPLICATE KEY UPDATE name = VALUES(name)");
        mysqli_stmt_bind_param($stmt, 'ss', $email, $nameFuerDb);
        $ok = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        // 2. Wunschgericht speichern. Die Nummer vergibt die Datenbank (AUTO_INCREMENT).
        if ($ok) {
            $stmt = mysqli_prepare($link,
                "INSERT INTO wunschgericht (name, beschreibung, erstellt_am, ersteller_email)
                 VALUES (?, ?, CURDATE(), ?)");
            mysqli_stmt_bind_param($stmt, 'sss', $gerichtName, $beschreibung, $email);
            $ok = mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
        }
        mysqli_close($link);

        if ($ok) {
            $erfolg = true;
            $gerichtName = $beschreibung = $erstellerName = $email = '';
        } else {
            $fehler[] = 'Ihr Wunsch konnte nicht gespeichert werden.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Wunschgericht melden – E-Mensa</title>
    <style>
        body { font-family: sans-serif; margin: 20px 40px; color: #333; }
        nav { padding-bottom: 15px; border-bottom: 1px solid #0c0c0c; margin-bottom: 30px; }
        nav a { text-decoration: none; color: #131313; font-weight: bold; }
        form { max-width: 500px; }
        label { display: block; margin-top: 12px; font-size: 14px; }
        input, textarea { width: 100%; padding: 6px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        textarea { height: 100px; }
        button { margin-top: 15px; padding: 6px 16px; border-radius: 12px; border: 1px solid #999; background: #e0e0e0; cursor: pointer; }
        .meldung { padding: 10px 15px; border-radius: 6px; margin-bottom: 15px; max-width: 500px; }
        .meldung-erfolg { border: 1px solid #2e7d32; background: #e8f5e9; }
        .meldung-fehler { border: 1px solid #b00020; background: #fdecea; }
    </style>
</head>
<body>
<nav>
    <a href="werbeseite.php">&larr; Zurück zur Hauptseite</a>
</nav>

<h1>Ihr Wunschgericht</h1>
<p>Welches Gericht fehlt Ihnen in der Mensa? Schreiben Sie es uns!</p>

<?php if ($erfolg): ?>
    <div class="meldung meldung-erfolg">Danke! Ihr Wunsch wurde gespeichert.</div>
<?php elseif (count($fehler) > 0): ?>
    <div class="meldung meldung-fehler">
        <ul>
            <?php foreach ($fehler as $f): ?>
                <li><?php echo e($f); ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form action="wunschgericht.php" method="post">
    <input type="hidden" name="csrf_token" value="<?php echo e($_SESSION['csrf_token']); ?>">

    <label for="gericht_name">Name des Gerichts:</label>
    <input type="text" id="gericht_name" name="gericht_name" maxlength="80"
           value="<?php echo e($gerichtName); ?>" required>

    <label for="beschreibung">Beschreibung (z. B. Hinweise zur Zubereitung):</label>
    <textarea id="beschreibung" name="beschreibung" maxlength="800" required><?php echo e($beschreibung); ?></textarea>

    <label for="ersteller_name">Ihr Name (optional):</label>
    <input type="text" id="ersteller_name" name="ersteller_name" maxlength="100"
           placeholder="anonym" value="<?php echo e($erstellerName); ?>">

    <label for="email">Ihre E-Mail:</label>
    <input type="email" id="email" name="email" maxlength="200"
           value="<?php echo e($email); ?>" required>

    <button type="submit">Wunsch abschicken</button>
</form>
</body>
</html>
