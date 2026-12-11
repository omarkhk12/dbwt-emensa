@extends("examples.layout.m4_7d_layout")

@section("header")
    <h1>Speiseplan</h1>
@endsection

@section("main")
    <ul>
        <li>Montag: Lasagne</li>
        <li>Dienstag: Gemüsepfanne</li>
        <li>Mittwoch: Forellenfilet</li>
    </ul>
    <p><a href="/m4_7d_layout?no=1">Zurück zu Seite 1</a></p>
@endsection

@section("footer")
    <p>Fußbereich von Seite 2</p>
@endsection
