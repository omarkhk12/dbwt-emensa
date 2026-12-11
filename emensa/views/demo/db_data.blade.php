@extends(".layouts.layout")

@section("content")
    <div>
    @if (isset($data['error']))
        <h1>Verbindung zur Datenbank fehlgeschlagen</h1>
        <p>Technische Meldung (Fehlercode {{$data['error_code']}}):</p>
        <pre>{{$data['error_code'] === 2002 ? 'Database connection refused' : $data['error_message']}}</pre>
        <h2>Was Sie prüfen sollten</h2>
        <ol>
            <li>Ist der MySQL- oder MariaDB-Server gestartet und erreichbar?</li>
            <li>Stimmen Host und Port in <code>config/db.php</code>?</li>
            <li>Sind Benutzername und Passwort korrekt, und existiert die konfigurierte Datenbank?</li>
        </ol>
    @else


    <article>
        <h1>Daten aus der Tabelle: Gerichte</h1>
        <p>Der <abbr title="DemoController.php">Controller</abbr> inkludiert das benötigte Model (gerichte.php in diesem Fall)
            und ruft die benötigte Funktion <code>db_gerichte_select_all()</code> zum Laden der Daten auf.</p>
        <ul class="list-unstyled">
            @forelse($data as $a)
                <li>{{$a['name']}}</li>
            @empty
                <li>
                    Keine Gerichte gefunden. Die Datenbankverbindung und Abfrage waren erfolgreich,
                    aber die Tabelle enthält keine Datensätze. Prüfen Sie, ob Sie die Beispieldaten
                    in die konfigurierte Datenbank importiert haben.
                </li>
            @endforelse
        </ul>
    </article>
    @endif
    </div>
@endsection
