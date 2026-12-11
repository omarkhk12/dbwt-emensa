@extends("examples.layout.m4_7d_layout")

@section("header")
    <h1>Willkommen in der E-Mensa</h1>
@endsection

@section("main")
    <p>Das ist Seite 1. Sie nutzt dasselbe Layout wie Seite 2, nur mit anderem Inhalt.</p>
    <p><a href="/m4_7d_layout?no=2">Weiter zu Seite 2</a></p>
@endsection

@section("footer")
    <p>Fußbereich von Seite 1</p>
@endsection
