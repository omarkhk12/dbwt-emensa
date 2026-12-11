<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield("title", "Ihre E-Mensa")</title>
    <link rel="stylesheet" href="/css/emensa.css">
</head>
<body>
<header>
    <nav>
        <a href="/#ankuendigung">Ankündigung</a>
        <a href="/#speisen">Speisen</a>
        <a href="/#zahlen">Zahlen</a>
        <a href="/#wichtig-fuer-uns">Wichtig für uns</a>
    </nav>
</header>

<main>
    @yield("content")
</main>

<footer>
    <ul class="footer-style">
        <li>&copy; E-Mensa GmbH</li>
        <li>&copy; Khashman Alturki</li>
        <li><a href="#">Impressum</a></li>
    </ul>
</footer>
</body>
</html>
