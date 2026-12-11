@extends("layouts.layout")

@section("cssextra")
    <style>
        .kategorien li:nth-child(even) {
            font-weight: bold;
        }
    </style>
@endsection

@section("content")
    <div>
        <h1>Kategorien</h1>
        <ul class="kategorien">
            @foreach($kategorien as $kategorie)
                <li>{{ $kategorie['name'] }}</li>
            @endforeach
        </ul>
    </div>
@endsection
