@extends("layouts.emensa")

@section("title", "Ihre E-Mensa")

@section("content")
    <h1>Bald gibt es Essen auch online!</h1>
    <section id="ankuendigung">
        <p>
            Willkommen bei der E-Mensa! Bald können Sie Ihr Essen bequem online auswählen und bestellen.
            Hier sehen Sie schon heute, was Sie erwartet: frische Gerichte zu fairen Preisen für
            Studierende und Gäste.
        </p>
    </section>

    <section id="speisen">
        <h2>Köstlichkeiten, die Sie erwarten</h2>
        <p>
            Sortierung: {{ $sortierung === 'ASC' ? 'aufsteigend' : 'absteigend' }}
            <a href="/?sort={{ $naechsteSortierung }}#speisen">
                {{ $naechsteSortierung === 'asc' ? 'aufsteigend sortieren' : 'absteigend sortieren' }}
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
            @forelse($gerichte as $gericht)
                <tr>
                    <td>{{ $gericht['name'] }}</td>
                    <td>{{ number_format($gericht['preis_intern'], 2, ',', '.') }} €</td>
                    <td>{{ number_format($gericht['preis_extern'], 2, ',', '.') }} €</td>
                    <td>{{ $gericht['allergene'] ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">Es sind keine Gerichte vorhanden.</td>
                </tr>
            @endforelse
            </tbody>
        </table>

        @if(count($allergene) > 0)
            <h3>Verwendete Allergene</h3>
            <ul>
                @foreach($allergene as $allergen)
                    <li>{{ $allergen['code'] }}: {{ $allergen['name'] }}</li>
                @endforeach
            </ul>
        @endif
    </section>

    <section id="zahlen">
        <h2>E-Mensa in Zahlen</h2>
        <div class="zahlen-container">
            <div><span class="zahl">{{ $anzahlSpeisen }}</span> Speisen</div>
        </div>
    </section>

    <section id="wichtig-fuer-uns">
        <h2>Das ist uns wichtig</h2>
        <ul>
            <li>Beste frische saisonale Zutaten</li>
            <li>Ausgewogene abwechslungsreiche Gerichte</li>
            <li>Sauberkeit</li>
        </ul>
    </section>
@endsection
