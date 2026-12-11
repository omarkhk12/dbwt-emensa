@extends("layouts.layout")

@section("content")
    <div>
        <h1>Gerichte über 2 € (intern)</h1>
        <ul>
            @forelse($gerichte as $gericht)
                <li>{{ $gericht['name'] }}: {{ number_format($gericht['preis_intern'], 2, ',', '.') }} €</li>
            @empty
                <li>Es sind keine Gerichte vorhanden</li>
            @endforelse
        </ul>
    </div>
@endsection
